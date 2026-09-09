<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /** Podešavanja koja frontend sme da vidi (ostala su interna za panel). */
    private const PUBLIC_SETTINGS = [
        'site_name',
        'tagline',
        'pilot_city',
        'project_owner',
        'footer_note',
        'contact_email',
        'contact_phone',
        'instagram',
        'facebook',
        'twitter',
        'github',
        'disclaimer_note',
        'unverified_note',
        'seo_title',
        'seo_description',
    ];

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'appName' => Setting::get('site_name', config('app.name')),
            'settings' => fn (): array => array_filter(
                array_intersect_key(Setting::allCached(), array_flip(self::PUBLIC_SETTINGS)),
                fn ($value): bool => $value !== null && $value !== '',
            ),
        ];
    }
}
