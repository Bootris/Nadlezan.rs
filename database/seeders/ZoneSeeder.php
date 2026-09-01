<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

/**
 * Zone geometry comes from OpenStreetMap administrative boundaries
 * (ODbL 1.0, © OpenStreetMap contributors), simplified via Nominatim.
 * Files live in database/data/zones/*.geojson; a zone without a file
 * keeps null geometry and is skipped by the resolver.
 */
class ZoneSeeder extends Seeder
{
    private const ZONES = [
        'GO Medijana' => 'go-medijana.geojson',
        'GO Palilula' => 'go-palilula.geojson',
        'GO Pantelej' => 'go-pantelej.geojson',
        'GO Crveni Krst' => 'go-crveni-krst.geojson',
        'GO Niška Banja' => 'go-niska-banja.geojson',
    ];

    public function run(): void
    {
        foreach (self::ZONES as $name => $file) {
            $path = database_path('data/zones/'.$file);

            Zone::updateOrCreate(
                ['name' => $name],
                ['geojson' => file_exists($path) ? json_decode(file_get_contents($path), true) : null],
            );
        }
    }
}
