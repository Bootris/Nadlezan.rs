<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

/**
 * Zone polygons (geojson) are a v1.1 task — until then every zone is null-geometry
 * and the resolver treats the whole city as one zone.
 */
class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['GO Medijana', 'GO Palilula', 'GO Pantelej', 'GO Crveni Krst', 'GO Niška Banja'] as $name) {
            Zone::updateOrCreate(['name' => $name]);
        }
    }
}
