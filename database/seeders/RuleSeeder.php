<?php

namespace Database\Seeders;

use App\Models\Conflict;
use App\Models\Institution;
use App\Models\JurisdictionRule;
use App\Models\ObjectType;
use App\Models\Zone;
use Illuminate\Database\Seeder;

/**
 * Initial mapping for Niš. Every rule is seeded as `unverified` — promotion to
 * verified_legal/verified_practice happens in Filament once the act is found
 * or the institution actually responds. No legal citations are invented.
 */
class RuleSeeder extends Seeder
{
    private const PENDING = 'Početno mapiranje — čeka proveru propisa (zahtev za informacije od javnog značaja).';

    public function run(): void
    {
        $inst = fn (string $short) => Institution::where('short_name', $short)->firstOrFail()->id;
        $type = fn (string $slug) => ObjectType::where('slug', $slug)->firstOrFail()->id;
        $zone = fn (string $name) => Zone::where('name', $name)->firstOrFail()->id;

        $rules = [
            // [slug, institution short_name, zone|null, priority, notes]
            ['klupa', 'JKP Gorica', null, 0, 'Parkovski mobilijar. '.self::PENDING],
            ['kanta-kontejner', 'JKP Mediana', null, 0, self::PENDING],
            ['divlja-deponija', 'JKP Mediana', null, 0, self::PENDING],
            ['pas-lutalica', 'JKP Mediana', null, 0, 'Zoohigijena. '.self::PENDING],
            ['drvo', 'JKP Gorica', null, 0, 'Javne zelene površine. '.self::PENDING],
            ['decije-igraliste', 'JKP Gorica', null, 0, 'Moguća i nadležnost gradskih opština. '.self::PENDING],
            ['saht-slivnik', 'JKP Naissus', null, 0, 'Kanalizaciona mreža. '.self::PENDING],
            ['saht-slivnik', 'Direkcija za izgradnju', null, 0, 'Slivnici na kolovozu — atmosferska kanalizacija. '.self::PENDING],
            ['fontana-cesma', 'JKP Naissus', null, 0, self::PENDING],
            ['javna-rasveta', 'Sekretarijat za kom. delatnosti', null, 10, 'Održavanje javne rasvete preko izvođača. '.self::PENDING],
            ['javna-rasveta', 'Elektrodistribucija', null, 0, 'Kada je problem u napajanju / na stubu EDS-a. '.self::PENDING],
            ['trotoar', 'Direkcija za izgradnju', null, 0, self::PENDING],
            ['kolovoz-rupa', 'Direkcija za izgradnju', null, 10, 'Gradske ulice i opštinski putevi. '.self::PENDING],
            ['kolovoz-rupa', 'Putevi Srbije', null, 0, 'Državni putevi I i II reda kroz grad. '.self::PENDING],
            ['semafor', 'Direkcija za izgradnju', null, 0, self::PENDING],
            ['saobracajni-znak', 'Direkcija za izgradnju', null, 0, self::PENDING],
            ['sportski-teren', 'Sekretarijat za kom. delatnosti', null, 0, 'Javni tereni na gradskom zemljištu. '.self::PENDING],
            ['autobusko-stajaliste', 'JKP Mediana', null, 0, 'Čišćenje i održavanje higijene stajališta. '.self::PENDING],
            ['autobusko-stajaliste', 'Direkcija za izgradnju', null, 0, 'Nadstrešnice i urbani mobilijar stajališta. '.self::PENDING],

            // Zone-specific examples (dormant until zone polygons land in v1.1).
            ['decije-igraliste', 'GO Medijana', 'GO Medijana', 0, 'Igrališta koja održava opština. '.self::PENDING],
            ['sportski-teren', 'GO Medijana', 'GO Medijana', 0, self::PENDING],
        ];

        foreach ($rules as [$slug, $institution, $zoneName, $priority, $notes]) {
            JurisdictionRule::updateOrCreate(
                [
                    'object_type_id' => $type($slug),
                    'institution_id' => $inst($institution),
                    'zone_id' => $zoneName ? $zone($zoneName) : null,
                ],
                [
                    'priority' => $priority,
                    'confidence' => 'unverified',
                    'notes' => $notes,
                ],
            );
        }

        // Known "vruć krompir" cases, tracked explicitly.
        Conflict::updateOrCreate(
            ['object_type_id' => $type('saht-slivnik'), 'zone_id' => null],
            [
                'institution_ids' => [$inst('JKP Naissus'), $inst('Direkcija za izgradnju')],
                'description' => 'Šahtovi i slivnici: fekalna kanalizacija (Naissus) vs atmosferska na kolovozu (Direkcija). Građanin sa ulice ne može da zna razliku.',
                'status' => 'open',
            ],
        );

        Conflict::updateOrCreate(
            ['object_type_id' => $type('autobusko-stajaliste'), 'zone_id' => null],
            [
                'institution_ids' => [$inst('JKP Mediana'), $inst('Direkcija za izgradnju')],
                'description' => 'Stajališta: higijena (Mediana) vs nadstrešnica i mobilijar (Direkcija).',
                'status' => 'open',
            ],
        );
    }
}
