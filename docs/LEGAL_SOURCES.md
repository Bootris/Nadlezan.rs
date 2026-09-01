# LEGAL_SOURCES.md — radni spisak propisa

Živi spisak akata kojima se proveravaju pravila nadležnosti. Akt sa statusom ✅
je pročitan u punom tekstu (lokalna kopija u `docs/sources/nis/`), unet u
`LegalActSeeder` sa doslovnim citatima i zakačen za pravila; ta pravila su u
`RuleSeeder`-u podignuta na `verified_legal`.

| Akt | Gde je objavljen | Šta pokriva | Status | Pravila |
|---|---|---|---|---|
| Odluka o komunalnom redu | Sl. list grada Niša 13/2023-preč. i 55/2026 | klupe (čl. 48), žardinjere (čl. 47), urbani mobilijar (čl. 75), šahtovi (čl. 25-26), sneg (čl. 34), česme/fontane (čl. 54) | ✅ | klupa, decije-igraliste, saht-slivnik, fontana-cesma, autobusko-stajaliste |
| Odluka o održavanju čistoće i upravljanju komunalnim otpadom | 12/2020-preč. i 18/2021 (postoji i 80/2021-preč., pun tekst nije skidan) | čistoća, otpad, posude za otpatke, česme/fontane/toaleti (čl. 2-3 → Mediana) | ✅ | kanta-kontejner, divlja-deponija, fontana-cesma, autobusko-stajaliste |
| Odluka o vodovodu i kanalizaciji | 89/2005-preč., 18/2017 i 48/2023 | Naissus (čl. 4), kanalizacija uklj. slivnike (čl. 8), atmosferska kanalizacija/ulični slivnici (čl. 39!) | ✅ | saht-slivnik |
| Odluka o održavanju javnih zelenih površina | 89/2005-preč., 38/2010, 18/2017 i 115/2022-dr. odluka | zelenilo = Mediana (čl. 4, NE Gorica!), klupe/dečiji rekviziti/parkovska oprema (čl. 22 t. 4) | ✅ | drvo, klupa, decije-igraliste |
| Odluka o obavljanju komunalne delatnosti zoohigijene | 10/2015 i 18/2017 | hvatanje i zbrinjavanje napuštenih životinja = Mediana (čl. 3) | ✅ | pas-lutalica |
| Odluka o raskopavanju površina javne namene | 18/2018 i 100/2019 | Direkcija za izgradnju = upravljač puta (čl. 4) | ✅ | kolovoz-rupa, trotoar |
| Odluka o utvrđivanju nekategorisanih puteva | 118/2018 | upravljač = JP za opštinske puteve i ulice (čl. 6) | ✅ | kolovoz-rupa |
| Odluka o javnom gradskom i prigradskom prevozu | 38/2011, 2/2012 i 85/2014 | stajališne oznake/panoi = Direkcija (čl. 9), nadstrešnice = Grad (čl. 10) | ✅ | autobusko-stajaliste |
| Osnivački akt JKP "Mediana" | 143/2016-preč., 3/2017-ispr., 18/2018 i 151/2024 | delatnosti Mediane uklj. urbani mobilijar | ✅ | (podrška) |
| Osnivački akt JKP "Naissus" | 51/2013-preč., 5/2014 i 135/2016 | 36.00 + 37.00 (uklj. kišnica) | ✅ | (podrška) |
| Osnivački akt JKP "Gorica" | 77/2015-preč. i 18/2016 | čl. 37: zelenilo → Mediana (2015); čl. 38: osvetljenje + signalizacija + dekoracija → Parking-servis (2015) | ✅ | drvo (podrška); ključ za javna-rasveta i semafor |
| Statut Grada Niša | 88/2008 | GO samo "predlažu mere" (čl. 85 t. 19) | ✅ | (kontekst za GO pravila) |
| Odluka o komunalnim delatnostima | 32/2007-preč. i dr. | čl. 4 (spisak poveravanja) PRESTAO DA VAŽI | ⚠️ ne koristi se | — |
| Odluka o javnoj rasveti / JPP ugovor | Sl. list 3/2020 (izmena; original ~2019) | JPP model za deo sistema osvetljenja | 🔍 aktuelni nosilac nepotvrđen | javna-rasveta |
| Osnivački akt JKP "Parking-servis" (aktuelna verzija) | ? | da li i danas drži osvetljenje + signalizaciju | 🔍 | javna-rasveta, semafor, saobracajni-znak |
| Zakon o putevima | Sl. glasnik RS 41/2018, 95/2018 | obaveze upravljača puta; državni putevi (Putevi Srbije) | 🔍 potvrditi članove | kolovoz-rupa |
| Statuti gradskih opština | sajtovi GO | šta konkretno održavaju opštine | 🔍 | decije-igraliste, sportski-teren |
| Odluka kojom je Direkcija 2019. postala upravljač puta | Sl. list ~2019, br. ? | formalni osnov statusa upravljača | 🔍 (status potvrđen posredno kroz čl. 4 raskopavanja) | kolovoz-rupa, trotoar |

Legenda statusa: ✅ pribavljen i citiran · 🔍 u potrazi / poslat zahtev · 📨 poslat
zahtev za informacije od javnog značaja (upisati datum) · ⚠️ neupotrebljiv.

> Pravilo bez ✅ akta ostaje `unverified` i tako se i prikazuje.
