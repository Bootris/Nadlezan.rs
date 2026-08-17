<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

/**
 * Contacts (phone/email/report_url/website) are intentionally left empty —
 * they get filled in through Filament once verified, never guessed.
 */
class InstitutionSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = [
            ['name' => 'JKP "Mediana" Niš', 'short_name' => 'JKP Mediana', 'type' => 'jkp'],
            ['name' => 'JKP "Naissus" Niš', 'short_name' => 'JKP Naissus', 'type' => 'jkp'],
            ['name' => 'JKP "Gorica" Niš', 'short_name' => 'JKP Gorica', 'type' => 'jkp'],
            ['name' => 'JKP "Objedinjena naplata" Niš', 'short_name' => 'Objedinjena naplata', 'type' => 'jkp'],
            ['name' => 'JKP "Parking servis" Niš', 'short_name' => 'Parking servis', 'type' => 'jkp'],
            ['name' => 'JKP "Tržnica" Niš', 'short_name' => 'JKP Tržnica', 'type' => 'jkp'],
            ['name' => 'JP "Nišstan" Niš', 'short_name' => 'Nišstan', 'type' => 'jkp'],
            ['name' => 'Direkcija za izgradnju grada Niša', 'short_name' => 'Direkcija za izgradnju', 'type' => 'jkp'],
            ['name' => 'Sekretarijat za komunalne delatnosti, energetiku i saobraćaj', 'short_name' => 'Sekretarijat za kom. delatnosti', 'type' => 'gradska_uprava'],
            ['name' => 'Gradska opština Medijana', 'short_name' => 'GO Medijana', 'type' => 'gradska_opstina'],
            ['name' => 'Gradska opština Palilula', 'short_name' => 'GO Palilula', 'type' => 'gradska_opstina'],
            ['name' => 'Gradska opština Pantelej', 'short_name' => 'GO Pantelej', 'type' => 'gradska_opstina'],
            ['name' => 'Gradska opština Crveni Krst', 'short_name' => 'GO Crveni Krst', 'type' => 'gradska_opstina'],
            ['name' => 'Gradska opština Niška Banja', 'short_name' => 'GO Niška Banja', 'type' => 'gradska_opstina'],
            ['name' => 'Elektrodistribucija Srbije', 'short_name' => 'Elektrodistribucija', 'type' => 'republicka'],
            ['name' => 'JP "Putevi Srbije"', 'short_name' => 'Putevi Srbije', 'type' => 'republicka'],
            ['name' => 'JVP "Srbijavode"', 'short_name' => 'Srbijavode', 'type' => 'republicka'],
        ];

        foreach ($institutions as $institution) {
            Institution::updateOrCreate(['name' => $institution['name']], $institution);
        }
    }
}
