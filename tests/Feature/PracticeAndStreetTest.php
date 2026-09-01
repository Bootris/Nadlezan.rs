<?php

namespace Tests\Feature;

use App\Models\Institution;
use App\Models\JurisdictionRule;
use App\Models\ObjectType;
use App\Models\PracticeReport;
use App\Models\Street;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PracticeAndStreetTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_street_rule_beats_city_wide_rule(): void
    {
        $street = Street::create(['name' => 'Bulevar Nikole Tesle']);

        JurisdictionRule::create([
            'object_type_id' => ObjectType::where('slug', 'kolovoz-rupa')->firstOrFail()->id,
            'institution_id' => Institution::where('short_name', 'Putevi Srbije')->firstOrFail()->id,
            'street_id' => $street->id,
            'priority' => 0,
            'confidence' => 'verified_legal',
            'legal_basis' => 'Deonica državnog puta kroz grad.',
        ]);

        // City-wide, Direkcija (priority 10) would win — the street match overrides it.
        $this->postJson('/api/resolve', [
            'object_type_slug' => 'kolovoz-rupa',
            'address' => 'Bulevar Nikole Tesle 15',
        ])
            ->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('used_ai', false)
            ->assertJsonPath('street', 'Bulevar Nikole Tesle')
            ->assertJsonPath('institution.short_name', 'Putevi Srbije');
    }

    public function test_street_matching_ignores_case_diacritics_and_house_number(): void
    {
        $street = Street::create(['name' => 'Vožda Karađorđa']);

        $this->assertSame('vozda karadjordja', $street->normalized_name);
        $this->assertTrue(
            app(\App\Services\LocationService::class)
                ->streetFor('ul. VOZDA KARADJORDJA 31b')
                ?->is($street) ?? false,
        );
    }

    public function test_resolve_returns_certainty_percentage(): void
    {
        $response = $this->postJson('/api/resolve', ['object_type_slug' => 'klupa'])->assertOk();

        $certainty = $response->json('certainty');
        $this->assertIsInt($certainty);
        // klupa: verified_legal, alone on the city level, no open conflict → high.
        $this->assertGreaterThanOrEqual(80, $certainty);
        $this->assertLessThanOrEqual(97, $certainty);
    }

    public function test_disagreeing_legal_and_practice_rules_produce_both_views(): void
    {
        config(['prism.providers.anthropic.api_key' => '']);

        JurisdictionRule::create([
            'object_type_id' => ObjectType::where('slug', 'klupa')->firstOrFail()->id,
            'institution_id' => Institution::where('short_name', 'JKP Gorica')->firstOrFail()->id,
            'priority' => 0,
            'confidence' => 'verified_practice',
            'practice_basis' => 'Građani prijavljuju da klupe u parkovima i dalje popravlja Gorica.',
        ]);

        $this->postJson('/api/resolve', ['object_type_slug' => 'klupa'])
            ->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('views_disagree', true)
            ->assertJsonPath('legal_says.institution.short_name', 'JKP Mediana')
            ->assertJsonPath('practice_says.institution.short_name', 'JKP Gorica')
            ->assertJsonPath('practice_says.basis', 'Građani prijavljuju da klupe u parkovima i dalje popravlja Gorica.');
    }

    public function test_practice_report_is_stored_as_pending_with_evidence(): void
    {
        Storage::fake();

        $this->post('/api/practice-reports', [
            'object_type_slug' => 'klupa',
            'address' => 'Obrenovićeva 10',
            'description' => 'Zvao sam Goricu, rekli su da nisu nadležni i uputili me na Medianu, koja je izašla i popravila klupu.',
            'steps' => json_encode([
                ['institution_name' => 'JKP Gorica', 'outcome' => 'uputili_dalje', 'note' => 'Rekli da zovem Medianu'],
                ['institution_name' => 'JKP Mediana', 'outcome' => 'resili', 'note' => null],
            ]),
            'reporter_name' => 'Mitar Mirić',
            'evidence' => [UploadedFile::fake()->image('mejl.png')],
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $report = PracticeReport::sole();
        $this->assertSame('pending', $report->status->value);
        $this->assertCount(2, $report->steps);
        $this->assertSame('JKP Mediana', $report->steps[1]['institution_name']);
        $this->assertCount(1, $report->evidence_paths);
        Storage::assertExists($report->evidence_paths[0]);
    }

    public function test_only_approved_practice_reports_appear_in_resolve_payload(): void
    {
        $type = ObjectType::where('slug', 'klupa')->firstOrFail();

        PracticeReport::create([
            'object_type_id' => $type->id,
            'description' => 'Prijava koja još čeka proveru — ne sme da se vidi.',
            'status' => 'pending',
        ]);
        PracticeReport::create([
            'object_type_id' => $type->id,
            'description' => 'Gorica me uputila na Medianu, Mediana rešila za tri dana.',
            'steps' => [['institution_name' => 'JKP Mediana', 'outcome' => 'resili', 'note' => null]],
            'institution_id' => Institution::where('short_name', 'JKP Mediana')->firstOrFail()->id,
            'status' => 'approved',
        ]);

        $response = $this->postJson('/api/resolve', ['object_type_slug' => 'klupa'])->assertOk();

        $reports = $response->json('practice_reports');
        $this->assertCount(1, $reports);
        $this->assertSame('Gorica me uputila na Medianu, Mediana rešila za tri dana.', $reports[0]['description']);
        $this->assertSame('JKP Mediana', $reports[0]['resolved_by']);
    }

    public function test_practice_report_requires_steps_and_description(): void
    {
        $this->postJson('/api/practice-reports', [
            'object_type_slug' => 'klupa',
            'description' => 'prekratko',
            'steps' => json_encode([]),
        ])->assertUnprocessable();
    }
}
