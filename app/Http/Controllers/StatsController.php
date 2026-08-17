<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Lookup;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class StatsController extends Controller
{
    public function __invoke(): Response
    {
        $winners = DB::table('lookups')
            ->join('jurisdiction_rules', 'lookups.resolved_rule_id', '=', 'jurisdiction_rules.id')
            ->join('institutions', 'jurisdiction_rules.institution_id', '=', 'institutions.id')
            ->groupBy('institutions.id', 'institutions.name', 'institutions.short_name')
            ->orderByDesc(DB::raw('count(*)'))
            ->limit(15)
            ->get([
                'institutions.id',
                'institutions.name',
                'institutions.short_name',
                DB::raw('count(*) as wins'),
            ]);

        return Inertia::render('Stats', [
            'winners' => $winners,
            'totalLookups' => Lookup::count(),
            'aiLookups' => Lookup::where('used_ai', true)->count(),
            'institutionCount' => Institution::where('active', true)->count(),
        ]);
    }
}
