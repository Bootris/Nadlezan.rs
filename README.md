# Nadlezan.rs

> **„Ko je bre nadležan?!"** — izaberi šta je pokvareno, čekni lokaciju, točak
> sreće ti kaže koja institucija to popravlja — sa pravnim osnovom i oznakom
> pouzdanosti. Pilot: **Niš**.

Pun spec: [docs/SPEC.md](docs/SPEC.md) · Propisi u proveri: [docs/LEGAL_SOURCES.md](docs/LEGAL_SOURCES.md)

## Stack

Laravel 12 · PostgreSQL 16 · Filament v4 (admin) · Inertia v2 + React 19 ·
Tailwind v4 · motion (točak) · react-leaflet · Prism PHP → Claude (samo
klasifikacija/izbor, nikad ne izmišlja institucije).

## Pokretanje (dev)

```bash
# 1. Postgres (Docker, jednom):
docker run -d --name nadlezan-pg --restart unless-stopped \
  -e POSTGRES_DB=nadlezan -e POSTGRES_USER=nadlezan -e POSTGRES_PASSWORD=nadlezan \
  -p 127.0.0.1:5432:5432 -v nadlezan-pgdata:/var/lib/postgresql/data postgres:16

# 2. Zavisnosti + env:
composer install && npm install
cp .env.example .env && php artisan key:generate
# u .env upiši ANTHROPIC_API_KEY=... (bez njega radi sve osim unosa slobodnim tekstom)

# 3. Baza:
php artisan migrate --seed        # traži pdo_pgsql na hostu (sudo apt install php8.2-pgsql)
bin/dartisan migrate --seed       # fallback: artisan kroz Docker dok ekstenzije nema

# 4. Dev serveri:
composer run dev                  # ili: php artisan serve + npm run dev
```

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
