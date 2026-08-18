<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\ObjectType;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Home', [
            'objectTypes' => ObjectType::query()
                ->where('active', true)
                ->orderBy('name_sr')
                ->get(['id', 'name_sr', 'slug', 'icon', 'category']),
            'institutionCount' => Institution::query()->where('active', true)->count(),
            'institutions' => Institution::query()
                ->where('active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'short_name']),
        ]);
    }
}
