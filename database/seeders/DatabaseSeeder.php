<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nadlezan.rs'],
            ['name' => 'Admin', 'password' => Hash::make('password')],
        );

        $this->call([
            InstitutionSeeder::class,
            ObjectTypeSeeder::class,
            ZoneSeeder::class,
            RuleSeeder::class,
            LegalActSeeder::class,
        ]);
    }
}
