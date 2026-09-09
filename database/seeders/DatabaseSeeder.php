<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nadlezan.rs'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => User::ROLE_ADMIN],
        );

        // Podrazumevana podešavanja — postojeće vrednosti iz panela se ne gaze.
        $defaults = [
            'site_name' => config('app.name', 'Nadlezan.rs'),
            'tagline' => 'ko je bre nadležan?!',
            'pilot_city' => 'Niš',
            'project_owner' => 'građanski projekat',
            'disclaimer_note' => 'Odgovori sa oznakom „neprovereno“ nisu pravni savet.',
            'unverified_note' => 'Oznaka „neprovereno“ znači da pravilo još nije vezano za konkretan propis — odgovor je najbolja procena, a ne citat iz akta.',
            'seo_description' => 'Ko je bre nadležan?! Saznaj odmah koja institucija popravlja pokvareni objekat u tvom gradu.',
        ];

        foreach ($defaults as $key => $value) {
            if (Setting::query()->where('key', $key)->doesntExist()) {
                Setting::set($key, $value);
            }
        }

        $this->call([
            InstitutionSeeder::class,
            ObjectTypeSeeder::class,
            ZoneSeeder::class,
            RuleSeeder::class,
            LegalActSeeder::class,
        ]);
    }
}
