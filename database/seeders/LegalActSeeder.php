<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\JurisdictionRule;
use App\Models\LegalAct;
use App\Models\ObjectType;
use App\Models\RuleLegalAct;
use App\Models\Zone;
use Illuminate\Database\Seeder;

/**
 * Curated legal acts and their article-level attachment to jurisdiction rules.
 *
 * Honesty policy: every entry here was read in the published source at the given
 * URL — nothing is invented. A rule may be promoted to `verified_legal` in
 * RuleSeeder ONLY if its attachments here include a concrete act + član + link.
 *
 * NOTE: for every rule listed in ATTACHMENTS the pivot rows are deleted and
 * rewritten on reseed (a corrected citation must not leave stale rows behind).
 * Rules not listed keep whatever was attached through Filament.
 */
class LegalActSeeder extends Seeder
{
    /** slug => [name, type, gazette_ref|null, url|null] */
    private const ACTS = [
        // Full texts read 2026-09-01; local copies in docs/sources/nis/ (README maps file => act).
        'odluka-komunalni-red' => [
            'Odluka o komunalnom redu',
            'odluka',
            '"Sl. list grada Niša", br. 13/2023 - prečišćen tekst i 55/2026',
            'https://www.paragraf.rs/propisi/odluka_o_komunalnom_redu-nis.html',
        ],
        'odluka-odrzavanje-cistoce' => [
            'Odluka o održavanju čistoće na površinama javne namene i upravljanju komunalnim otpadom',
            'odluka',
            '"Sl. list grada Niša", br. 12/2020 - prečišćen tekst i 18/2021',
            'https://demo.paragraf.rs/combined/Old/t/t2021_03/NI_018_2021_005.htm',
        ],
        'odluka-vodovod-kanalizacija' => [
            'Odluka o vodovodu i kanalizaciji',
            'odluka',
            '"Sl. list grada Niša", br. 89/2005 - prečišćeni tekst, 18/2017 i 48/2023',
            'https://demo.paragraf.rs/combined/Old/t/t2023_06/NIS_048_2023_007.htm',
        ],
        'odluka-zelene-povrsine' => [
            'Odluka o održavanju javnih zelenih površina',
            'odluka',
            '"Sl. list grada Niša", br. 89/2005 - prečišćeni tekst, 38/2010, 18/2017 i 115/2022 - dr. odluka',
            'https://demo.paragraf.rs/combined/Old/t/t2022_11/NIS_115_2022_100.htm',
        ],
        'odluka-zoohigijena' => [
            'Odluka o obavljanju komunalne delatnosti zoohigijene na teritoriji Grada Niša',
            'odluka',
            '"Sl. list grada Niša", br. 10/2015 i 18/2017',
            'https://demo.paragraf.rs/combined/Old/t/t2017_03/t03_0362.htm',
        ],
        'odluka-raskopavanje' => [
            'Odluka o raskopavanju površina javne namene',
            'odluka',
            '"Sl. list grada Niša", br. 18/2018 i 100/2019',
            'https://demo.paragraf.rs/combined/Old/t/t2019_12/t12_0140.htm',
        ],
        'odluka-nekategorisani-putevi' => [
            'Odluka o utvrđivanju nekategorisanih puteva',
            'odluka',
            '"Sl. list grada Niša", br. 118/2018',
            'https://demo.paragraf.rs/combined/Old/t/t2018_12/t12_0379.htm',
        ],
        'odluka-javni-prevoz' => [
            'Odluka o javnom gradskom i prigradskom prevozu putnika na teritoriji Grada Niša',
            'odluka',
            '"Sl. list grada Niša", br. 38/2011, 2/2012 i 85/2014',
            'https://demo.paragraf.rs/combined/Old/t/t2014_10/t10_0373.htm',
        ],
        'osnivanje-jkp-mediana' => [
            'Odluka o osnivanju Javnog komunalnog preduzeća "Mediana" Niš',
            'osnivacki_akt',
            '"Sl. list grada Niša", br. 143/2016 - prečišćen tekst, 3/2017 - ispr., 18/2018 i 151/2024',
            'https://demo.paragraf.rs/combined/Old/t/t2025_01/NIS_151_2024_001.htm',
        ],
        'osnivanje-jkp-naissus' => [
            'Odluka o osnivanju Javnog komunalnog preduzeća za vodovod i kanalizaciju "Naissus" Niš',
            'osnivacki_akt',
            '"Sl. list grada Niša", br. 51/2013 - prečišćen tekst, 5/2014 i 135/2016',
            'https://demo.paragraf.rs/combined/Old/t/t2016_12/t12_0203.htm',
        ],
        'osnivanje-jkp-gorica' => [
            'Odluka o osnivanju Javnog komunalnog preduzeća "Gorica" Niš',
            'osnivacki_akt',
            '"Sl. list grada Niša", br. 77/2015 - prečišćen tekst i 18/2016',
            'https://demo.paragraf.rs/combined/Old/t/t2016_03/t03_0288.htm',
        ],
        'statut-grada-nisa' => [
            'Statut Grada Niša',
            'statut',
            '"Sl. list grada Niša", br. 88/2008',
            'https://demo.paragraf.rs/combined/Old/t/t2008_10/t10_0078.htm',
        ],
    ];

    /**
     * 'object_type_slug|institution short_name|zone name or -'
     *   => [[act_slug, article|null, excerpt|null, note|null], ...]
     * Order matters: it is the display order (zakon → odluka → osnivački akt).
     */
    private const ATTACHMENTS = [
        'klupa|JKP Mediana|-' => [
            ['odluka-komunalni-red', 'čl. 48 st. 2',
                'Klupe postavlja i održava JKP "Mediana" Niš.',
                null],
            ['odluka-komunalni-red', 'čl. 75',
                'Dekorisanje grada u delu postavljanja i održavanja urbanog mobilijara (klupe, žardinjere, dečiji mobilijar i sl.) vrši JKP "Mediana" Niš, na osnovu posebnog programa za tekuću godinu, na koji saglasnost daje Gradsko veće Grada Niša.',
                'Klupe i kao urbani mobilijar u okviru dekorisanja grada.'],
            ['odluka-zelene-povrsine', 'čl. 22 t. 4',
                'Komunalno preduzeće dužno je da: [...] održava u ispravnom stanju klupe, korpe za otpatke, dečije rekvizite i elemente parkovske opreme;',
                'Parkovske klupe — "komunalno preduzeće" je JKP "Mediana" (čl. 4 iste odluke).'],
        ],
        'kanta-kontejner|JKP Mediana|-' => [
            ['odluka-odrzavanje-cistoce', 'čl. 2 st. 1',
                'Održavanje čistoće na površinama javne namene je čišćenje i pranje asfaltiranih, betonskih, popločanih i drugih površina javne namene, prikupljanje i odvoženje komunalnog otpada sa tih površina, održavanje i pražnjenje posuda za otpatke na površinama javne namene kao i održavanje javnih česmi, bunara, fontana, kupališta, plaža i toaleta.',
                null],
            ['odluka-odrzavanje-cistoce', 'čl. 3',
                'Održavanje čistoće na površinama javne namene i upravljanje komunalnim otpadom obavlja Javno komunalno preduzeće "Mediana"- Niš.',
                null],
        ],
        'divlja-deponija|JKP Mediana|-' => [
            ['odluka-odrzavanje-cistoce', 'čl. 2 st. 2',
                'Upravljanje komunalnim otpadom je sakupljanje komunalnog otpada, njegovo odvoženje, tretman i bezbedno odlaganje uključujući upravljanje, održavanje, saniranje i zatvaranje deponija, kao i selekcija sekundarnih sirovina i održavanje, njihovo skladištenje i tretman.',
                null],
            ['odluka-odrzavanje-cistoce', 'čl. 3',
                'Održavanje čistoće na površinama javne namene i upravljanje komunalnim otpadom obavlja Javno komunalno preduzeće "Mediana"- Niš.',
                null],
        ],
        'pas-lutalica|JKP Mediana|-' => [
            ['odluka-zoohigijena', 'čl. 3 st. 2',
                'Poslove iz stava 1, od alineje 1 do alineje 4 obavlja JKP "Mediana" Niš (u daljem tekstu: Preduzeće).',
                'Alineje 1-4: hvatanje, zbrinjavanje, veterinarska nega i smeštaj napuštenih i izgubljenih životinja (pasa i mačaka) u prihvatilište; lišavanje života neizlečivo bolesnih; kontrola i smanjenje populacije; neškodljivo uklanjanje leševa sa javnih površina.'],
        ],
        'drvo|JKP Mediana|-' => [
            ['odluka-zelene-povrsine', 'čl. 4 st. 1',
                'Održavanje i zaštitu javnih zelenih površina na teritoriji Grada Niša obavlja Javno komunalno preduzeće "Mediana" Niš (u daljem tekstu: komunalno preduzeće), osnovano od strane Grada Niša radi obavljanja navedene komunalne delatnosti kao delatnosti od opšteg interesa.',
                null],
            ['osnivanje-jkp-gorica', 'čl. 37',
                'Preduzeće i Javno komunalno preduzeće "Mediana" Niš zaključiće poseban ugovor do 1. novembra 2015. godine, kojim će se bliže urediti preuzimanje obavljanja komunalne delatnosti održavanja javnih zelenih površina iz JKP "Gorica" Niš u JKP "Medijana" Niš [...]',
                'Zelenilo je 2015. prešlo iz Gorice u Medianu; Gorici je ostalo zelenilo grobalja.'],
        ],
        'decije-igraliste|JKP Mediana|-' => [
            ['odluka-zelene-povrsine', 'čl. 22 t. 4',
                'Komunalno preduzeće dužno je da: [...] održava u ispravnom stanju klupe, korpe za otpatke, dečije rekvizite i elemente parkovske opreme;',
                'Dečiji rekviziti na javnim zelenim površinama — "komunalno preduzeće" je JKP "Mediana" (čl. 4 iste odluke).'],
            ['odluka-komunalni-red', 'čl. 75',
                'Dekorisanje grada u delu postavljanja i održavanja urbanog mobilijara (klupe, žardinjere, dečiji mobilijar i sl.) vrši JKP "Mediana" Niš, na osnovu posebnog programa za tekuću godinu, na koji saglasnost daje Gradsko veće Grada Niša.',
                'Dečiji mobilijar u okviru dekorisanja grada.'],
        ],
        'saht-slivnik|JKP Naissus|-' => [
            ['odluka-vodovod-kanalizacija', 'čl. 39',
                'Atmosfersku kanalizaciju, odnosno ulične slivnike održava preduzeće iz člana 4. ove odluke na osnovu posebnog ugovora.',
                'Preduzeće iz čl. 4 je JKP "Naissus" — dakle i slivnici na kolovozu (atmosferska kanalizacija) su Naissus, ne upravljač puta.'],
            ['odluka-vodovod-kanalizacija', 'čl. 4',
                'Komunalne delatnosti snabdevanje vodom za piće i prečišćavanje i odvođenje atmosferskih i otpadnih voda obavlja Javno komunalno preduzeće za vodovod i kanalizaciju "Naissus" Niš (u daljem tekstu: preduzeće), koje je Grad Niš osnovao za obavljanje ovih komunalnih delatnosti.',
                null],
            ['odluka-komunalni-red', 'čl. 26 st. 4',
                'O održavanju otvora iz člana 25. stav 2. tačka 1. ove odluke staraju se subjekti kojima pripadaju instalacije i uređaji u otvoru.',
                'Šahtovi pripadaju vlasniku instalacija — za vodovodne i kanalizacione otvore to je Naissus; za toplovodne, električne i telefonske odgovaraju njihovi vlasnici.'],
        ],
        'fontana-cesma|JKP Mediana|-' => [
            ['odluka-odrzavanje-cistoce', 'čl. 2 st. 1',
                'Održavanje čistoće na površinama javne namene je [...] održavanje i pražnjenje posuda za otpatke na površinama javne namene kao i održavanje javnih česmi, bunara, fontana, kupališta, plaža i toaleta.',
                null],
            ['odluka-odrzavanje-cistoce', 'čl. 3',
                'Održavanje čistoće na površinama javne namene i upravljanje komunalnim otpadom obavlja Javno komunalno preduzeće "Mediana"- Niš.',
                null],
            ['odluka-komunalni-red', 'čl. 54 st. 2-3',
                'Održavanje javnih česmi obezbeđuje nadležna gradska opština preko nadležnog javno komunalnog preduzeća u slučaju da su priključene na gradski vodovodni sistem [...] Održavanje fontana obezbeđuje grad u skladu sa zakonom i propisima grada.',
                'Sredstva obezbeđuju gradska opština (česme) i Grad (fontane), a operativno održavanje vrši JKP po odluci o čistoći.'],
        ],
        'kolovoz-rupa|Direkcija za izgradnju|-' => [
            ['odluka-raskopavanje', 'čl. 4',
                'Raskopavanje površine javne namene sa savremenim zastorom (asfalt, behaton, beton, kocka i sl.) i javnih zelenih površina obezbeđuje investitor, a uslove za raskopavanje površine javne namene i njihovo dovođenje u prvobitno odnosno tehnički ispravno stanje određuje JP Direkcija za izgradnju grada Niša, kao upravljač puta na teritoriji Grada Niša (u daljem tekstu: Direkcija).',
                'Odluka Direkciju izričito označava kao upravljača puta na teritoriji Grada Niša; obaveza održavanja javnog puta proizilazi iz Zakona o putevima.'],
            ['odluka-nekategorisani-putevi', 'čl. 6',
                'Delatnost upravljanja nekategorisanim putevima obavlja javno preduzeće koje je osnovano za obavljanje delatnosti upravljanja opštinskim putevima i ulicama na teritoriji Grada Niša (u daljem tekstu: upravljač javnog puta).',
                null],
        ],
        'trotoar|Direkcija za izgradnju|-' => [
            ['odluka-raskopavanje', 'čl. 4',
                'Raskopavanje površine javne namene sa savremenim zastorom (asfalt, behaton, beton, kocka i sl.) i javnih zelenih površina obezbeđuje investitor, a uslove za raskopavanje površine javne namene i njihovo dovođenje u prvobitno odnosno tehnički ispravno stanje određuje JP Direkcija za izgradnju grada Niša, kao upravljač puta na teritoriji Grada Niša (u daljem tekstu: Direkcija).',
                'Trotoar je deo javnog puta; Direkcija je upravljač puta na teritoriji Grada Niša.'],
        ],
        'autobusko-stajaliste|Direkcija za izgradnju|-' => [
            ['odluka-javni-prevoz', 'čl. 9 st. 5-6',
                'O postavljanju i održavanju stajališnih oznaka stara se JP Direkcija za izgradnju Grada. O postavljanju i održavanju informativnih panoa stara se Direkcija.',
                null],
            ['odluka-javni-prevoz', 'čl. 10 st. 2',
                'Grad se stara o postavljanju i održavanju nadstrešnica autobuskih stajališta.',
                'Nadstrešnice obezbeđuje Grad, a Direkcija predlaže njihovo postavljanje (čl. 10 st. 3).'],
        ],
        'autobusko-stajaliste|JKP Mediana|-' => [
            ['odluka-odrzavanje-cistoce', 'čl. 3',
                'Održavanje čistoće na površinama javne namene i upravljanje komunalnim otpadom obavlja Javno komunalno preduzeće "Mediana"- Niš.',
                'Higijena stajališta kao površine javne namene.'],
            ['odluka-komunalni-red', 'čl. 34 st. 1 t. 2',
                'javno komunalno preduzeće, odnosno drugo privredno društvo ili preduzetnik kome je poverena komunalna delatnost održavanja čistoće na površinama javne namene - za uklanjanje snega i leda sa stajališta javnog prevoza, sa pešačkih zona, javnih stepeništa, trotoara širih od 5 m, trotoara ispred pešačkih prelaza i podzemnih prolaza;',
                'Delatnost čistoće je poverena JKP "Mediana" (čl. 3 Odluke o održavanju čistoće).'],
        ],
    ];

    public function run(): void
    {
        $acts = [];
        foreach (self::ACTS as $slug => [$name, $type, $gazetteRef, $url]) {
            $acts[$slug] = LegalAct::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'type' => $type, 'gazette_ref' => $gazetteRef, 'url' => $url],
            );
        }

        foreach (self::ATTACHMENTS as $ruleKey => $rows) {
            [$typeSlug, $instShort, $zoneName] = explode('|', $ruleKey);

            $rule = JurisdictionRule::query()
                ->where('object_type_id', ObjectType::where('slug', $typeSlug)->firstOrFail()->id)
                ->where('institution_id', Institution::where('short_name', $instShort)->firstOrFail()->id)
                ->where('zone_id', $zoneName === '-' ? null : Zone::where('name', $zoneName)->firstOrFail()->id)
                ->firstOrFail();

            RuleLegalAct::where('jurisdiction_rule_id', $rule->id)->delete();

            foreach ($rows as [$actSlug, $article, $excerpt, $note]) {
                RuleLegalAct::create([
                    'jurisdiction_rule_id' => $rule->id,
                    'legal_act_id' => $acts[$actSlug]->id,
                    'article' => $article,
                    'excerpt' => $excerpt,
                    'note' => $note,
                ]);
            }
        }
    }
}
