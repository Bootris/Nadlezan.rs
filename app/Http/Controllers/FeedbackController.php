<?php

namespace App\Http\Controllers;

use App\Models\Lookup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function __invoke(Request $request, Lookup $lookup): JsonResponse
    {
        $data = $request->validate([
            'feedback' => ['required', 'in:correct,wrong'],
        ]);

        $lookup->update(['feedback' => $data['feedback']]);

        return response()->json(['ok' => true]);
    }
}
