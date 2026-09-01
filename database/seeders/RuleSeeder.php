<?php

namespace Database\Seeders;

use App\Models\Conflict;
use App\Models\Institution;
use App\Models\JurisdictionRule;
use App\Models\ObjectType;
use App\Models\Zone;
use Illuminate\Database\Seeder;

/**
 * Initial mapping for Niš. Confidence and the one-line legal summary live in the
 * tuples below — `verified_legal` is set ONLY where LegalActSeeder attaches a
 * concrete act + član + citat + link for the same rule. No legal citations are
 * invented; unresearched rules stay `unverified`.
 *
 * NOTE: reseeding overwrites Filament edits to these rules (seeders are the
 * fixtures / source of truth for the curated dataset).
 */
class RuleSeeder extends Seeder
{
    private const PENDING = 'Početno mapiranje — čeka proveru propisa (zahtev za informacije od javnog značaja).';

    public function run(): void
    {
        $inst = fn (string $short) => Institution::where('short_name', $short)->firstOrFail()->id;
        $type = fn (string $slug) => ObjectType::where('slug', $slug)->firstOrFail()->id;
        $zone = fn (string $name) => Zone::where('name', $name)->firstOrFail()->id;

        // Mappings the 2026-09-01 legal research disproved (full texts in
        // docs/sources/nis/): greenery and street furniture moved from Gorica
        // to Mediana back in 2015 (osnivački akt Gorice čl. 37), and javne
        // česme/fontane are maintained by Mediana under the čistoća odluka,
        // not by Naissus. Deleted here so a reseed of an existing DB does not
        // leave the stale rules behind (upsert key includes institution_id).
        $obsolete = [
            ['klupa', 'JKP Gorica', null],
            ['drvo', 'JKP Gorica', null],
            ['decije-igraliste', 'JKP Gorica', null],
            ['fontana-cesma', 'JKP Naissus', null],
        ];
        foreach ($obsolete as [$slug, $institution, $zoneName]) {
            JurisdictionRule::where('object_type_id', $type($slug))
                ->where('institution_id', $inst($institution))
                ->where('zone_id', $zoneName ? $zone($zoneName) : null)
                ->delete();
        }

        $rules = [
            // [slug, institution short_name, zone|null, priority, confidence, legal_basis|null, notes]
            ['klupa', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o komunalnom redu, čl. 48: "Klupe postavlja i održava JKP „Mediana“ Niš."',
                // ruleHint() shows the first sentence — keep it free of "čl." abbreviations.
                'Klupe na javnim površinama i parkovski mobilijar. Važi i za parkovske klupe (čl. 22 t. 4 Odluke o zelenim površinama) i klupe kao urbani mobilijar (čl. 75 Odluke o komunalnom redu).'],
            ['kanta-kontejner', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o održavanju čistoće, čl. 2 i 3 — održavanje i pražnjenje posuda za otpatke na površinama javne namene obavlja JKP "Mediana".',
                null],
            ['divlja-deponija', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o održavanju čistoće, čl. 2 i 3 — upravljanje komunalnim otpadom (uklj. saniranje deponija) obavlja JKP "Mediana".',
                null],
            ['pas-lutalica', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o zoohigijeni, čl. 3 — hvatanje i zbrinjavanje napuštenih i izgubljenih životinja obavlja JKP "Mediana".',
                'Zoohigijena.'],
            ['drvo', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o održavanju javnih zelenih površina, čl. 4 — održavanje i zaštitu javnog zelenila obavlja JKP "Mediana".',
                'Javne zelene površine. Delatnost je 2015. prešla iz JKP "Gorica" u Medianu (čl. 37 osnivačkog akta Gorice); Gorici je ostalo zelenilo grobalja.'],
            ['decije-igraliste', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o održavanju javnih zelenih površina, čl. 22 t. 4 — komunalno preduzeće (JKP "Mediana") održava dečije rekvizite i parkovsku opremu.',
                'Dečiji rekviziti i parkovska oprema na javnim zelenim površinama. I dečiji mobilijar u okviru dekorisanja grada (čl. 75 Odluke o komunalnom redu).'],
            ['saht-slivnik', 'JKP Naissus', null, 10, 'verified_legal',
                'Odluka o vodovodu i kanalizaciji, čl. 39 — atmosfersku kanalizaciju, odnosno ulične slivnike, održava JKP "Naissus" na osnovu posebnog ugovora.',
                'Kanalizaciona mreža i ulični slivnici. Šahtovi drugih instalacija pripadaju njihovim vlasnicima (čl. 26 Odluke o komunalnom redu).'],
            ['saht-slivnik', 'Direkcija za izgradnju', null, 0, 'unverified', null,
                'Slivnici na kolovozu. Po čl. 39 Odluke o vodovodu i kanalizaciji ipak ih održava Naissus — pravilo ostaje zbog prakse prebacivanja na upravljača puta.'],
            ['fontana-cesma', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o održavanju čistoće, čl. 2 i 3 — održavanje javnih česmi i fontana spada u delatnost čistoće koju obavlja JKP "Mediana".',
                'Javne česme i fontane održava Mediana u okviru delatnosti čistoće. Sredstva obezbeđuju gradska opština (česme) i Grad (fontane) po čl. 54 Odluke o komunalnom redu.'],
            ['javna-rasveta', 'Sekretarijat za kom. delatnosti', null, 10, 'unverified', null,
                'Održavanje javne rasvete preko izvođača. Delatnost je 2015. preneta u JKP Parking-servis (čl. 38 osnivačkog akta Gorice), a od 2019. deo sistema održava privatni partner po JPP modelu — aktuelni nosilac nije potvrđen. '.self::PENDING],
            ['javna-rasveta', 'Elektrodistribucija', null, 0, 'unverified', null, 'Kada je problem u napajanju / na stubu EDS-a. '.self::PENDING],
            ['trotoar', 'Direkcija za izgradnju', null, 0, 'verified_legal',
                'Odluka o raskopavanju površina javne namene, čl. 4 — JP Direkcija za izgradnju grada Niša je upravljač puta na teritoriji Grada Niša.',
                'Trotoar je deo javnog puta; obaveza održavanja proizilazi iz Zakona o putevima.'],
            ['kolovoz-rupa', 'Direkcija za izgradnju', null, 10, 'verified_legal',
                'Odluka o raskopavanju površina javne namene, čl. 4 — JP Direkcija za izgradnju grada Niša je upravljač puta na teritoriji Grada Niša.',
                'Gradske ulice i opštinski putevi. Obuhvata i nekategorisane puteve (čl. 6 Odluke o utvrđivanju nekategorisanih puteva).'],
            ['kolovoz-rupa', 'Putevi Srbije', null, 0, 'unverified', null, 'Državni putevi I i II reda kroz grad. '.self::PENDING],
            ['semafor', 'Direkcija za izgradnju', null, 0, 'unverified', null,
                'Horizontalna, vertikalna i svetlosna signalizacija. Delatnost je 2015. preneta iz Gorice u JKP Parking-servis (čl. 38 osnivačkog akta Gorice); aktuelni nosilac nije potvrđen. '.self::PENDING],
            ['saobracajni-znak', 'Direkcija za izgradnju', null, 0, 'unverified', null,
                'Horizontalna, vertikalna i svetlosna signalizacija. Delatnost je 2015. preneta iz Gorice u JKP Parking-servis (čl. 38 osnivačkog akta Gorice); aktuelni nosilac nije potvrđen. '.self::PENDING],
            ['sportski-teren', 'Sekretarijat za kom. delatnosti', null, 0, 'unverified', null, 'Javni tereni na gradskom zemljištu. '.self::PENDING],
            ['autobusko-stajaliste', 'JKP Mediana', null, 0, 'verified_legal',
                'Odluka o održavanju čistoće, čl. 3 — čistoća površina javne namene; Odluka o komunalnom redu, čl. 34 t. 2 — sneg i led sa stajališta.',
                'Čišćenje i održavanje higijene stajališta.'],
            ['autobusko-stajaliste', 'Direkcija za izgradnju', null, 0, 'verified_legal',
                'Odluka o javnom prevozu, čl. 9 — stajališne oznake i informativne panoe postavlja i održava JP Direkcija za izgradnju.',
                'Stajališne oznake i informativni panoi. Nadstrešnice obezbeđuje Grad, a Direkcija samo predlaže njihovo postavljanje (čl. 10).'],

            // Zone-specific rules (active now that zone polygons are seeded).
            ['decije-igraliste', 'GO Medijana', 'GO Medijana', 0, 'unverified', null,
                'Igrališta koja održava opština. Statut GO Medijana nije proveren; Statut Grada (čl. 85 t. 19) opštinama daje samo predlaganje mera. '.self::PENDING],
            ['sportski-teren', 'GO Medijana', 'GO Medijana', 0, 'unverified', null, self::PENDING],
        ];

        foreach ($rules as [$slug, $institution, $zoneName, $priority, $confidence, $legalBasis, $notes]) {
            JurisdictionRule::updateOrCreate(
                [
                    'object_type_id' => $type($slug),
                    'institution_id' => $inst($institution),
                    'zone_id' => $zoneName ? $zone($zoneName) : null,
                ],
                [
                    'priority' => $priority,
                    'confidence' => $confidence,
                    'legal_basis' => $legalBasis,
                    'notes' => $notes,
                ],
            );
        }

        // Known "vruć krompir" cases, tracked explicitly.
        Conflict::updateOrCreate(
            ['object_type_id' => $type('saht-slivnik'), 'zone_id' => null],
            [
                'institution_ids' => [$inst('JKP Naissus'), $inst('Direkcija za izgradnju')],
                'description' => 'Šahtovi i slivnici: na papiru je rešeno — čl. 39 Odluke o vodovodu i kanalizaciji ulične slivnike (atmosfersku kanalizaciju) izričito daje Naissusu, "na osnovu posebnog ugovora". U praksi se slivnici na kolovozu prebacuju na upravljača puta (Direkciju), a taj "poseban ugovor" je nevidljiv građaninu.',
                'status' => 'open',
            ],
        );

        Conflict::updateOrCreate(
            ['object_type_id' => $type('autobusko-stajaliste'), 'zone_id' => null],
            [
                'institution_ids' => [$inst('JKP Mediana'), $inst('Direkcija za izgradnju')],
                'description' => 'Stajališta su podeljena na tri adrese: higijena i sneg (Mediana, čl. 34 t. 2 Odluke o komunalnom redu), stajališne oznake i panoi (Direkcija, čl. 9 Odluke o javnom prevozu), a nadstrešnice obezbeđuje Grad (čl. 10). Za polomljenu nadstrešnicu nijedno JKP nije direktno nadležno.',
                'status' => 'open',
            ],
        );
    }
}
