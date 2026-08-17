<?php

return [
    // Claude model used for classification / disambiguation (selection only).
    'ai_model' => env('NADLEZAN_AI_MODEL', 'claude-haiku-4-5-20251001'),

    // Minimum number of wheel segments; padded with other institutions.
    'wheel_min_segments' => 6,

    // Cache TTLs (seconds) — same input must not re-call Claude / Nominatim.
    'ai_cache_ttl' => 60 * 60 * 24 * 30,
];
