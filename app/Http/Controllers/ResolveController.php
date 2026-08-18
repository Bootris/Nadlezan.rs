<?php

namespace App\Http\Controllers;

use App\Ai\ClaudeResolver;
use App\Models\Institution;
use App\Models\JurisdictionRule;
use App\Models\Lookup;
use App\Models\ObjectType;
use App\Models\Zone;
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
        $candidates = $engine->candidates($type, $zone);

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

        $rule = $engine->match($type, $zone);

        // 3. AI only as fallback, selection among existing rules only.
        if (! $rule) {
            $disambiguation = $ai->disambiguate($candidates, [
                'tip objekta' => $type->name_sr,
                'zona' => $zone?->name ?? 'nepoznata',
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

        return response()->json([
            'lookup_id' => $lookup->id,
            'resolved' => true,
            'used_ai' => $usedAi,
            'ai_reasoning' => $aiReasoning,
            'object_type' => $this->typePayload($type),
            'zone' => $zone?->name,
            'address' => $address,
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
            'confidence' => $rule->confidence->value,
            'confidence_label' => $rule->confidence->label(),
            'rule_hint' => $this->ruleHint($rule->notes),
            'contact' => [
                'phone' => $rule->institution->phone,
                'email' => $rule->institution->email,
                'report_url' => $rule->institution->report_url,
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
     * Wheel segments: candidate institutions first, padded with other known
     * institutions to a minimum count so the wheel looks real even when the
     * rule engine already knows the answer.
     */
    private function wheelPayload($candidates, JurisdictionRule $winner): array
    {
        $segments = $candidates->pluck('institution')->unique('id')->values();

        $min = (int) config('nadlezan.wheel_min_segments', 6);

        if ($segments->count() < $min) {
            $padding = Institution::query()
                ->where('active', true)
                ->whereNotIn('id', $segments->pluck('id'))
                ->inRandomOrder()
                ->limit($min - $segments->count())
                ->get();

            $segments = $segments->concat($padding)->shuffle()->values();
        }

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
