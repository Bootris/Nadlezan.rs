# Nadlezan.rs

> **„Ko je bre nadležan?!"** — izaberi šta je pokvareno, čekni lokaciju, točak
> sreće ti kaže koja institucija to popravlja — sa pravnim osnovom i oznakom
> pouzdanosti. Pilot: **Niš**.

Pun spec: [docs/SPEC.md](docs/SPEC.md) · Propisi u proveri: [docs/LEGAL_SOURCES.md](docs/LEGAL_SOURCES.md)

## Stack

Laravel 12 · PostgreSQL 16 · Filament v4 (admin) · Inertia v2 + React 19 ·
Tailwind v4 · motion (točak) · react-leaflet · Prism PHP → Claude (samo
klasifikacija/izbor, nikad ne izmišlja institucije).

## Pokretanje (dev) — jedna komanda

```bash
./start
```

Skripta sama: ugasi prethodnu instancu ako radi (uvek najviše jedna), podigne
Postgres kontejner (napravi ga ako ne postoji), sačeka da primi konekcije,
instalira zavisnosti ako fale, odradi migracije, pa drži app server + Vite.
Gašenje: **Ctrl+C** ili **`./stop`**.

- Sajt je **uvek na http://localhost:8001** (pomeri se samo ako taj port drži
  tuđ program — skripta tada ispiše koji je uzela). Ručno: `APP_PORT=9000 ./start`.
- Ako host PHP nema `pdo_pgsql`, server automatski ide kroz Docker
  (`sail-8.2/app`); posle `sudo apt install php8.2-pgsql` sama pređe na host PHP.

Prvi put: u `.env` upiši `ANTHROPIC_API_KEY=...` (bez njega radi sve osim unosa
slobodnim tekstom) i seeduj bazu: `bin/dartisan db:seed`.

- Sajt: http://localhost:8000
- Admin (Filament): http://localhost:8000/admin — `admin@nadlezan.rs` / `password`
- Testovi: `php artisan test` (ili `bin/dartisan test`) — gađaju bazu `nadlezan_test`
  (`docker exec nadlezan-pg createdb -U nadlezan nadlezan_test` ako ne postoji)

## Kako radi resolver

1. `POST /api/resolve` → `LocationService` (tačka → zona, point-in-polygon).
2. `RuleEngine` — deterministički: zona pobeđuje ceo grad, viši `priority` pobeđuje.
   Tačno jedan pobednik → gotovo, **bez AI poziva**.
3. Claude (`app/Ai/ClaudeResolver`) ulazi samo kad je unos slobodan tekst
   (klasifikacija u postojeći tip) ili kad su pravila nerešena (bira **isključivo
   između postojećih pravila**). Bez API ključa: tekst-unos vraća poruku da se
   izabere tip ručno, a nerešena pravila padaju na najspecifičnijeg kandidata.
4. Svaki upit se loguje u `lookups`; 👍/👎 sa kartice puni `feedback` — to je
   mehanizam kojim `unverified` pravila napreduju.

## Podaci — pošteno po difoltu

Sva seed-pravila su `unverified` (vidljivo označeno na sajtu), bez izmišljenih
citata; kontakti institucija su prazni dok se ne provere (unose se kroz Filament).
Proces provere: [docs/LEGAL_SOURCES.md](docs/LEGAL_SOURCES.md) i stranica
`/metodologija`.
