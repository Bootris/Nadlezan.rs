<!DOCTYPE html>
<html lang="sr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="{{ \App\Models\Setting::get('seo_description', 'Ko je bre nadležan?! Saznaj odmah koja institucija popravlja pokvareni objekat u tvom gradu.') }}" />
        <meta name="theme-color" content="#17132e" />
        <title inertia>{{ \App\Models\Setting::get('seo_title', \App\Models\Setting::get('site_name', config('app.name', 'Nadlezan.rs'))) }}</title>

        {{-- the wheel itself, as the tab icon --}}
        <link rel="icon" href="/favicon.ico" sizes="16x16 32x32 48x48" />
        <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
        <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,600,800|instrument-sans:400,500,600|ibm-plex-mono:400,600" rel="stylesheet" />
        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.jsx'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
