<!DOCTYPE html>
<html lang="sr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Ko je bre nadležan?! Saznaj odmah koja institucija popravlja pokvareni objekat u tvom gradu." />
        <title inertia>{{ config('app.name', 'Nadlezan.rs') }}</title>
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
