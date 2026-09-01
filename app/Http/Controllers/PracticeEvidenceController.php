<?php

namespace App\Http\Controllers;

use App\Models\PracticeReport;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Streams one evidence file of a practice report to the logged-in admin. */
class PracticeEvidenceController extends Controller
{
    public function __invoke(PracticeReport $report, int $index): StreamedResponse
    {
        $path = $report->evidence_paths[$index] ?? null;

        abort_unless($path && Storage::exists($path), 404);

        return Storage::response($path);
    }
}
