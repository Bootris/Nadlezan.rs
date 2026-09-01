<?php

namespace App\Http\Controllers;

use App\Models\ObjectType;
use App\Models\PracticeReport;
use App\Services\LocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Citizen-submitted "nadležnost iz prakse": what actually happened when they
 * reported a problem — the chain of institutions they were bounced between,
 * with evidence. Everything lands as `pending` and is moderated in Filament;
 * nothing is public until an admin approves it.
 */
class PracticeReportController extends Controller
{
    public function __invoke(Request $request, LocationService $location): JsonResponse
    {
        $data = $request->validate([
            'object_type_slug' => ['required', 'string', 'exists:object_types,slug'],
            'lookup_id' => ['nullable', 'integer', 'exists:lookups,id'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'steps' => ['required'], // JSON string from multipart, or an array
            'reporter_name' => ['nullable', 'string', 'max:120'],
            'reporter_contact' => ['nullable', 'string', 'max:190'],
            'evidence' => ['nullable', 'array', 'max:5'],
            'evidence.*' => ['file', 'mimes:jpg,jpeg,png,webp,heic,pdf', 'max:8192'],
        ], [
            'description.min' => 'Opiši iskustvo u bar par rečenica — to je dokazna vrednost prijave.',
        ]);

        $steps = $this->validatedSteps($data['steps']);

        $evidencePaths = collect($request->file('evidence', []))
            ->map(fn ($file) => $file->store('practice-evidence'))
            ->values()
            ->all();

        $type = ObjectType::where('slug', $data['object_type_slug'])->firstOrFail();
        $street = $location->streetFor($data['address'] ?? null);

        $report = PracticeReport::create([
            'object_type_id' => $type->id,
            'lookup_id' => $data['lookup_id'] ?? null,
            'street_id' => $street?->id,
            'zone_id' => $street?->zone_id,
            'address' => $data['address'] ?? null,
            'description' => $data['description'],
            'steps' => $steps,
            'evidence_paths' => $evidencePaths ?: null,
            'reporter_name' => $data['reporter_name'] ?? null,
            'reporter_contact' => $data['reporter_contact'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'ok' => true,
            'id' => $report->id,
            'message' => 'Hvala! Prijava je primljena i čeka proveru — posle odobrenja postaje deo baze "nadležnost iz prakse".',
        ]);
    }

    /**
     * Steps arrive as a JSON string (multipart) or an array: each step is one
     * stop in the bounce chain — where the citizen called and what happened.
     *
     * @return array<int, array{institution_name: string, outcome: string, note: ?string}>
     */
    private function validatedSteps(mixed $raw): array
    {
        if (is_string($raw)) {
            $raw = json_decode($raw, true);
        }

        $validator = Validator::make(['steps' => $raw], [
            'steps' => ['required', 'array', 'min:1', 'max:10'],
            'steps.*.institution_name' => ['required', 'string', 'max:120'],
            'steps.*.outcome' => ['required', 'in:resili,uputili_dalje,odbili,bez_odgovora'],
            'steps.*.note' => ['nullable', 'string', 'max:500'],
        ], [
            'steps.required' => 'Dodaj bar jedan korak — kome si se javio/la i šta se desilo.',
            'steps.*.institution_name.required' => 'Svaki korak mora da ima naziv institucije.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return collect($validator->validated()['steps'])
            ->map(fn ($step) => [
                'institution_name' => trim($step['institution_name']),
                'outcome' => $step['outcome'],
                'note' => isset($step['note']) ? trim($step['note']) : null,
            ])
            ->values()
            ->all();
    }
}
