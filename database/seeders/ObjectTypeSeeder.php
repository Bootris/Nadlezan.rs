<?php

namespace Database\Seeders;

use App\Models\ObjectType;
use Illuminate\Database\Seeder;

class ObjectTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name_sr' => 'Klupa', 'slug' => 'klupa', 'icon' => '🪑', 'category' => 'mobilijar', 'keywords' => ['klupa', 'klupica', 'polomljena klupa', 'sedenje u parku']],
            ['name_sr' => 'Kanta / kontejner', 'slug' => 'kanta-kontejner', 'icon' => '🗑️', 'category' => 'otpad', 'keywords' => ['kanta', 'kontejner', 'smeće', 'đubre', 'prepun kontejner']],
            ['name_sr' => 'Javna rasveta', 'slug' => 'javna-rasveta', 'icon' => '💡', 'category' => 'rasveta', 'keywords' => ['sijalica', 'bandera', 'rasveta', 'mrak', 'ne radi svetlo', 'ulično svetlo']],
            ['name_sr' => 'Šaht / slivnik', 'slug' => 'saht-slivnik', 'icon' => '🕳️', 'category' => 'voda', 'keywords' => ['šaht', 'slivnik', 'poklopac', 'kanalizacija', 'odvod', 'otvoren šaht']],
            ['name_sr' => 'Drvo / drvored', 'slug' => 'drvo', 'icon' => '🌳', 'category' => 'zelenilo', 'keywords' => ['drvo', 'grana', 'stablo', 'drvored', 'orezivanje', 'palo drvo']],
            ['name_sr' => 'Dečije igralište', 'slug' => 'decije-igraliste', 'icon' => '🛝', 'category' => 'mobilijar', 'keywords' => ['igralište', 'ljuljaška', 'tobogan', 'klackalica', 'pesak']],
            ['name_sr' => 'Sportski teren', 'slug' => 'sportski-teren', 'icon' => '⚽', 'category' => 'mobilijar', 'keywords' => ['teren', 'koš', 'gol', 'mreža', 'basket', 'balon']],
            ['name_sr' => 'Trotoar', 'slug' => 'trotoar', 'icon' => '🚶', 'category' => 'infrastruktura', 'keywords' => ['trotoar', 'pločnik', 'ploče', 'pešačka staza', 'ulegnuće']],
            ['name_sr' => 'Kolovoz / rupa na putu', 'slug' => 'kolovoz-rupa', 'icon' => '🛣️', 'category' => 'infrastruktura', 'keywords' => ['rupa', 'kolovoz', 'asfalt', 'udarna rupa', 'put', 'ulica']],
            ['name_sr' => 'Semafor', 'slug' => 'semafor', 'icon' => '🚦', 'category' => 'saobracaj', 'keywords' => ['semafor', 'ne radi semafor', 'raskrsnica', 'treperi žuto']],
            ['name_sr' => 'Saobraćajni znak', 'slug' => 'saobracajni-znak', 'icon' => '🛑', 'category' => 'saobracaj', 'keywords' => ['znak', 'tabla', 'saobraćajni znak', 'oboren znak']],
            ['name_sr' => 'Divlja deponija', 'slug' => 'divlja-deponija', 'icon' => '🚯', 'category' => 'otpad', 'keywords' => ['deponija', 'divlja deponija', 'šut', 'bačeno đubre', 'gomila smeća']],
            ['name_sr' => 'Pas lutalica', 'slug' => 'pas-lutalica', 'icon' => '🐕', 'category' => 'otpad', 'keywords' => ['pas', 'psi', 'lutalice', 'čopor', 'ujeo pas', 'zoohigijena']],
            ['name_sr' => 'Fontana / česma', 'slug' => 'fontana-cesma', 'icon' => '⛲', 'category' => 'voda', 'keywords' => ['fontana', 'česma', 'javna česma', 'ne radi voda']],
            ['name_sr' => 'Autobusko stajalište', 'slug' => 'autobusko-stajaliste', 'icon' => '🚌', 'category' => 'saobracaj', 'keywords' => ['stajalište', 'autobus', 'nadstrešnica', 'red vožnje', 'razbijeno staklo']],
        ];

        foreach ($types as $type) {
            ObjectType::updateOrCreate(['slug' => $type['slug']], $type);
        }
    }
}
