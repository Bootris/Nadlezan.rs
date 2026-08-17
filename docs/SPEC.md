# Nadlezan.rs — MVP Spec

> "Ko je bre nadležan?!" — instant answer to who is responsible for fixing a broken
> object in the city, with a wheel-of-fortune animation while the answer resolves.
> Scope v1: **objects + fast answers only.** No user accounts, no reporting workflow,
> no crowdsourced object registry yet.

**Odstupanje od originalnog speca:** baza je **PostgreSQL od prvog dana** (odluka
vlasnika projekta), ne SQLite.

---

## 1. Stack

| Layer | Choice | Why |
|---|---|---|
| Backend | **Laravel 12** | Same ecosystem as MVP Srbije → easy future integration |
| Admin | **Filament v4** | CRUD for jurisdiction rules + institutions, zero custom admin UI |
| DB | **PostgreSQL 16** | Od starta (izmena speca); geo needs are just lat/lng for MVP, no PostGIS |
| Frontend | **Inertia v2 + React 19** | Wheel animation is much easier in React; still one repo, no separate API |
| Styling | **Tailwind CSS v4** | |
| Animation | **framer-motion** (`motion`) | Wheel spin easing + result reveal |
| Map | **react-leaflet + OSM tiles** | Free, no API key |
| Geocoding | **Nominatim** (OSM) | Free; cache results aggressively (usage policy: 1 req/s) |
| AI | **Claude API via Prism PHP** (`prism-php/prism`) | Clean Laravel LLM abstraction; fallback: direct Anthropic API |
| Confetti | **canvas-confetti** | The "win" moment when the wheel stops |

**Deliberately NOT in MVP:** auth, queues (use sync driver), Next.js, PostGIS,
mobile app, MVP Srbije OAuth integration (design the API for it, don't build it).

---

## 2. Core concept: rules first, AI second

The resolver must be **deterministic when possible, AI only as fallback**:

1. User picks an **object type** (icon grid) + **location** (map pin / GPS) — OR types
   free text / uploads a photo.
2. **Rule engine** (pure SQL/PHP): match `object_type` (+ optional zone) against
   `jurisdiction_rules`. If exactly one confident rule → answer, no AI call.
3. **AI fallback** (Claude): only when input is free text/photo (classify into an
   object type) or when multiple rules conflict (pick + explain). The AI **chooses
   among existing rules** — it never invents an institution.
4. Every answer ships with: institution, **legal basis citation** (act, article,
   source URL), confidence badge, contact + "how to report" link.

Confidence enum on every rule:
- `verified_legal` — confirmed against a published act (odluka, statut, ugovor)
- `verified_practice` — confirmed by real-world outcome / institution response
- `unverified` — best guess, shown with a clear disclaimer

The wheel spins during resolution latency (min ~2.5s even on instant rule hits,
for the show), then lands on the winning institution segment.

---

## 3. Data model

```
institutions
  id, name, short_name, type (jkp|gradska_uprava|gradska_opstina|republicka|privatna),
  logo_path, phone, email, report_url, website, active

object_types
  id, name_sr, slug, icon, category (mobilijar|infrastruktura|zelenilo|saobracaj|otpad|rasveta|voda),
  keywords (json — for AI classification hints), active

zones                        -- optional granularity; MVP can run with zone = null
  id, name (e.g. "GO Medijana"), geojson (nullable)

jurisdiction_rules
  id, object_type_id, zone_id (nullable = whole city), institution_id,
  legal_basis (text), legal_source_url, legal_source_ref (e.g. "Sl. list Grada Niša 45/2023, čl. 12"),
  confidence (verified_legal|verified_practice|unverified),
  priority (int — resolves overlaps), notes, active

conflicts                    -- explicitly modeled "vruć krompir" cases
  id, object_type_id, zone_id, institution_ids (json), description, status (open|resolved)

lookups                      -- every query, the growth engine of the dataset
  id, input_type (picker|text|photo), raw_input, resolved_object_type_id,
  lat, lng, resolved_rule_id, used_ai (bool), ai_reasoning (text, nullable),
  feedback (null|correct|wrong), created_at
```

Notes:
- `priority` + `zone` handle overlaps (e.g. tree on sidewalk: rule for "drvored uz
  gradsku ulicu" beats generic "zelenilo").
- `lookups.feedback` (👍/👎 after each answer) is how `unverified` rules get promoted.
- No `objects` table in v1 — object *types* are enough for answers. Add the mapped
  object registry in v2.

---

## 4. Resolver flow (backend)

```
POST /api/resolve
  { object_type_slug? , text? , photo? , lat, lng }

ResolveController
  → LocationService: lat/lng → zone (point-in-polygon on zone geojson, or null)
  → if object_type_slug: RuleEngine::match(type, zone)
      → 1 rule  → done (used_ai = false)
      → 0 or 2+ → ClaudeResolver::disambiguate(candidates, context)
  → if text/photo: ClaudeResolver::classify(input) → object_type → RuleEngine
  → log Lookup, return:
      { institution, legal_basis, legal_source_ref, source_url, confidence,
        contact: {phone, email, report_url}, wheel_target_segment_id, lookup_id }

POST /api/lookups/{id}/feedback   { feedback: correct|wrong }
```

Claude prompts live in `app/Ai/Prompts/` as plain PHP/blade strings, versioned in
git. System prompt hard rule: *respond with a JSON object selecting from the
provided candidate rules/types only; never invent institutions.*

---

## 5. Wheel of fortune (frontend spec)

- **SVG wheel**, segments = institutions present in the candidate set (min 6 segments;
  pad with other known institutions so it looks like a real wheel even when the rule
  engine already knows the answer).
- Spin starts immediately on submit. Result arrives async → compute final rotation
  so the pointer lands on `wheel_target_segment_id`.
- Physics: `framer-motion` animate rotation with `easeOut` (cubic-bezier), total
  4–6 full turns, duration = max(2.5s, actual latency). Tick sound per segment
  (respect `prefers-reduced-motion`: skip spin, fade in result).
- Landing: confetti burst + result card slides up:
  **"NADLEŽAN JE: JKP Naissus"** → legal basis, confidence badge, contact buttons
  (call / email / report form), 👍👎 feedback, **Share** button.
- Share: OG-image card per result ("Točak kaže: …") — generate with a blade
  template + `spatie/browsershot` *or* defer to v1.1 (static OG image is fine
  for launch).

Components:
```
resources/js/
  pages/Home.jsx            -- picker + map + free text input
  pages/Result.jsx          -- (or modal on Home)
  components/Wheel.jsx
  components/ObjectTypeGrid.jsx
  components/LocationPicker.jsx   -- leaflet map + "koristi moju lokaciju"
  components/ResultCard.jsx
  components/ConfidenceBadge.jsx
```

---

## 6. Feature list

**MVP (v1) — ship this:**
1. Object type icon grid (12–15 types) + location picker
2. Free-text input → AI classification (photo upload optional, cut if slow)
3. Wheel animation → result card with legal basis + contacts
4. 👍👎 feedback on every answer
5. Filament admin: institutions, object types, rules, conflicts, lookups review
6. Public stats page: "najčešći dobitnici točka" (counts per institution) — free viral content
7. Static pages: O projektu, Metodologija (how legal verification works), Disclaimer

**v1.1:** share OG cards, zone polygons (gradske opštine), lookup heatmap
**v2:** mapped object registry (crowdsourced pins + photos), "sporne nadležnosti"
public tracker, API tokens
**v3:** MVP Srbije integration (OAuth2 + resolve API on project creation),
white-label for other cities

---

## 7. Seed data (day one)

Institutions (Niš): JKP Mediana, JKP Naissus, JKP Gorica, JKP Objedinjena naplata,
JKP Parking servis, JKP Tržnica, JP Nišstan, Direkcija/uprava za puteve (check current
name), Sekretarijat za komunalne delatnosti, GO Medijana / Palilula / Pantelej /
Crveni Krst / Niška Banja, Elektrodistribucija Srbije, JP Putevi Srbije, Srbija Vode.

Object types (start set): klupa, kanta/kontejner, javna rasveta, šaht/slivnik, drvo,
dečije igralište, sportski teren, trotoar, kolovoz/rupa, semafor, saobraćajni znak,
divlja deponija, pas lutalica, fontana/česma, autobusko stajalište.

Rules: hand-write ~30 for GO Medijana first, each with `legal_source_ref`. Where the
act isn't public yet → `unverified` + note "čeka zahtev za informacije od javnog
značaja".

---

## 8. Repo bootstrap

Vidi README.md za stvarne korake (Postgres kroz Docker + `bin/dartisan` dok host
PHP ne dobije `pdo_pgsql`).

Structure:
```
app/
  Ai/ (ClaudeResolver.php, Prompts/)
  Services/ (RuleEngine.php, LocationService.php)
  Filament/Resources/ (Institution, ObjectType, JurisdictionRule, Conflict, Lookup)
  Http/Controllers/ (ResolveController, FeedbackController)
database/seeders/ (InstitutionSeeder, ObjectTypeSeeder, RuleSeeder)
docs/ (this file, LEGAL_SOURCES.md — running list of acts + where found)
```

## 9. Anti-goals / guardrails

- No auth, no roles, no queues, no Docker in v1 (izuzetak: lokalni Postgres kontejner). Postgres + one VPS.
- AI never invents institutions or legal bases — selection only, from seeded rules.
- Every legal claim links to a source or is visibly marked `unverified`.
- Minimal footprint: no packages beyond the table above until a feature demands it.
- Cache Nominatim + Claude classification results (same text → same answer, no re-call).
