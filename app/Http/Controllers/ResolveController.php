<?php

namespace App\Http\Controllers;

use App\Ai\ClaudeResolver;
use App\Enums\Confidence;
use App\Models\Institution;
use App\Models\JurisdictionRule;
use App\Models\Lookup;
use App\Models\ObjectType;
use App\Models\PracticeReport;
use App\Services\LocationService;
use App\Services\RuleEngine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResolveController extends Controller
{
    public function __invoke(
        Request $request,
        RuleEngine $engine,
        LocationService $location,
        ClaudeResolver $ai,
    ): JsonResponse {
        $data = $request->validate([
            'object_type_slug' => ['nullable', 'string', 'exists:object_types,slug'],
            'text' => ['nullable', 'string', 'max:500'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'address' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:8192'],
        ]);

        $hasPhoto = $request->hasFile('photo');

        if (blank($data['object_type_slug'] ?? null) && blank($data['text'] ?? null) && ! $hasPhoto) {
            throw ValidationException::withMessages([
                'object_type_slug' => 'Izaberi tip objekta ili opiši problem svojim rečima.',
            ]);
        }

        $lat = isset($data['lat']) ? (float) $data['lat'] : null;
        $lng = isset($data['lng']) ? (float) $data['lng'] : null;
        $address = $data['address'] ?? null;
        $zone = $location->zoneFor($lat, $lng);
        $street = $location->streetFor($address);

        // Photo is stored (and logged) no matter which classification path runs.
        $photoPath = $hasPhoto ? $request->file('photo')->store('lookup-photos') : null;

        $usedAi = false;
        $aiReasoning = null;
        $inputType = filled($data['object_type_slug'] ?? null)
            ? 'picker'
            : ($hasPhoto ? 'photo' : 'text');

        // 1. Object type: direct pick, or AI classification of photo / free text.
        if ($inputType === 'picker') {
            $type = ObjectType::query()
                ->where('slug', $data['object_type_slug'])
                ->where('active', true)
                ->firstOrFail();
        } else {
            $classification = $hasPhoto
                ? $ai->classifyPhoto(Storage::path($photoPath), $data['text'] ?? null)
                : $ai->classify($data['text']);

            if ($classification === null) {
                throw ValidationException::withMessages($hasPhoto
                    ? ['photo' => 'Prepoznavanje sa fotografije trenutno nije dostupno — izaberi tip objekta iz liste.']
                    : ['text' => 'Prepoznavanje iz teksta trenutno nije dostupno — izaberi tip objekta iz liste.']);
            }

            $type = $classification['object_type'];
            $usedAi = true;
            $aiReasoning = $classification['reasoning'];

            if (! $type) {
                throw ValidationException::withMessages($hasPhoto
                    ? ['photo' => 'Nismo prepoznali tip objekta sa fotografije — probaj drugačije ili izaberi iz liste.']
                    : ['text' => 'Nismo prepoznali tip objekta iz opisa — probaj drugačije ili izaberi iz liste.']);
            }
        }

        // 2. Deterministic rule engine first.
        $candidates = $engine->candidates($type, $zone, $street);

        if ($candidates->isEmpty()) {
            $lookup = $this->logLookup($inputType, $data, $type, $lat, $lng, null, $usedAi, $aiReasoning, $address, $photoPath);

            return response()->json([
                'lookup_id' => $lookup->id,
                'resolved' => false,
                'object_type' => $this->typePayload($type),
                'zone' => $zone?->name,
                'address' => $address,
                'message' => 'Za ovaj tip objekta još nemamo pravilo nadležnosti. Zabeležili smo upit — dodajemo ga u bazu.',
            ]);
        }

        $rule = $engine->match($type, $zone, $street);

        // 3. AI only as fallback, selection among existing rules only.
        if (! $rule) {
            $disambiguation = $ai->disambiguate($candidates, [
                'tip objekta' => $type->name_sr,
                'zona' => $zone?->name ?? 'nepoznata',
                'ulica' => $street?->name,
                'adresa' => $address,
                'opis korisnika' => $data['text'] ?? null,
            ]);

            if ($disambiguation) {
                $rule = $disambiguation['rule'];
                $usedAi = true;
                $aiReasoning = trim(($aiReasoning ? $aiReasoning.' ' : '').$disambiguation['reasoning']);
            } else {
                // AI unavailable: fall back to the most specific / highest priority candidate.
                $rule = $candidates->first();
            }
        }

        $lookup = $this->logLookup($inputType, $data, $type, $lat, $lng, $rule, $usedAi, $aiReasoning, $address, $photoPath);

        $views = $engine->views($candidates);
        $viewsDisagree = $views['legal'] && $views['practice']
            && $views['legal']->institution_id !== $views['practice']->institution_id;

        return response()->json([
            'lookup_id' => $lookup->id,
            'resolved' => true,
            'used_ai' => $usedAi,
            'ai_reasoning' => $aiReasoning,
            'object_type' => $this->typePayload($type),
            'zone' => $zone?->name,
            'street' => $street?->name,
            'address' => $address,
            'certainty' => $engine->certainty($rule, $candidates),
            'institution' => [
                'id' => $rule->institution->id,
                'name' => $rule->institution->name,
                'short_name' => $rule->institution->short_name,
                'type' => $rule->institution->type->value,
                'type_label' => $rule->institution->type->label(),
                'website' => $rule->institution->website,
            ],
            'legal_basis' => $rule->legal_basis,
            'legal_source_ref' => $rule->legal_source_ref,
            'legal_source_url' => $rule->legal_source_url,
            'legal_norms' => $rule->legalActs->map(fn ($act) => [
                'name' => $act->name,
                'type' => $act->type->value,
                'type_label' => $act->type->label(),
                'gazette_ref' => $act->gazette_ref,
                'url' => $act->url,
                'article' => $act->pivot->article,
                'excerpt' => $act->pivot->excerpt,
                'note' => $act->pivot->note,
            ])->values()->all(),
            'confidence' => $rule->confidence->value,
            'confidence_label' => $rule->confidence->label(),
            'rule_hint' => $this->ruleHint($rule->notes),
            'practice_basis' => $rule->practice_basis,
            'practice_reports' => $this->practiceReportsPayload($type),
            'legal_says' => $this->viewPayload($views['legal']),
            'practice_says' => $this->viewPayload($views['practice']),
            'views_disagree' => $viewsDisagree,
            'contact' => [
                'phone' => $rule->institution->phone,
                'email' => $rule->institution->email,
                'report_url' => $rule->institution->report_url,
                'director_name' => $rule->institution->director_name,
                'director_title' => $rule->institution->director_title,
                'contacts_checked_at' => $rule->institution->contacts_checked_at?->format('d.m.Y.'),
            ],
            'wheel' => $this->wheelPayload($candidates, $rule),
        ]);
    }

    private function typePayload(ObjectType $type): array
    {
        return [
            'id' => $type->id,
            'name_sr' => $type->name_sr,
            'slug' => $type->slug,
            'icon' => $type->icon,
        ];
    }

    /**
     * One side of the "zakon kaže / praksa kaže" split: institution, phone
     * and the one-line basis, so the user can check both numbers.
     */
    private function viewPayload(?JurisdictionRule $rule): ?array
    {
        if (! $rule) {
            return null;
        }

        return [
            'institution' => [
                'id' => $rule->institution->id,
                'name' => $rule->institution->name,
                'short_name' => $rule->institution->short_name,
            ],
            'phone' => $rule->institution->phone,
            'basis' => $rule->confidence === Confidence::VerifiedPractice
                ? ($rule->practice_basis ?? $rule->legal_basis)
                : ($rule->legal_basis ?? $rule->practice_basis),
        ];
    }

    /**
     * Approved citizen experiences for this object type — the bounce chain and
     * who in the end solved it. Reporter identity stays private; descriptions
     * are moderated (and can be edited) in Filament before approval.
     */
    private function practiceReportsPayload(ObjectType $type): array
    {
        return PracticeReport::query()
            ->approved()
            ->where('object_type_id', $type->id)
            ->with('institution')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($report) => [
                'date' => $report->created_at->format('d.m.Y.'),
                'address' => $report->address,
                'description' => $report->description,
                'steps' => collect($report->steps ?? [])->map(fn ($step) => [
                    'institution_name' => $step['institution_name'] ?? '',
                    'outcome' => $step['outcome'] ?? '',
                    'note' => $step['note'] ?? null,
                ])->values()->all(),
                'resolved_by' => $report->institution?->short_name,
                'has_evidence' => filled($report->evidence_paths),
            ])
            ->values()
            ->all();
    }

    /**
     * First sentence of the rule's notes as a human hint — null when the notes
     * are empty or start with the seeding boilerplate ("Početno mapiranje …").
     */
    private function ruleHint(?string $notes): ?string
    {
        $notes = trim((string) $notes);

        if ($notes === '') {
            return null;
        }

        $first = trim(Str::before($notes.' ', '. '));

        if ($first === '' || str_starts_with($first, 'Početno mapiranje')) {
            return null;
        }

        return rtrim($first, '.');
    }

    /**
     * Wheel segments: EVERY active institution is on the wheel — that's the
     * show. Candidates are in the mix, the pointer still lands on the winner.
     */
    private function wheelPayload($candidates, JurisdictionRule $winner): array
    {
        $segments = $candidates->pluck('institution')->unique('id')->values();

        $padding = Institution::query()
            ->where('active', true)
            ->whereNotIn('id', $segments->pluck('id'))
            ->get();

        $segments = $segments->concat($padding)->shuffle()->values();

        return [
            'segments' => $segments->map(fn ($i) => [
                'id' => $i->id,
                'name' => $i->name,
                'short_name' => $i->short_name ?? $i->name,
            ])->all(),
            'target_segment_id' => $winner->institution_id,
        ];
    }

    private function logLookup(
        string $inputType,
        array $data,
        ?ObjectType $type,
        ?float $lat,
        ?float $lng,
        ?JurisdictionRule $rule,
        bool $usedAi,
        ?string $aiReasoning,
        ?string $address = null,
        ?string $photoPath = null,
    ): Lookup {
        return Lookup::create([
            'input_type' => $inputType,
            'raw_input' => $data['text'] ?? $data['object_type_slug'] ?? null,
            'resolved_object_type_id' => $type?->id,
            'lat' => $lat,
            'lng' => $lng,
            'address' => $address,
            'photo_path' => $photoPath,
            'resolved_rule_id' => $rule?->id,
            'used_ai' => $usedAi,
            'ai_reasoning' => $aiReasoning,
        ]);
    }
}
