<?php

namespace Tests\Feature;

use App\Models\Lookup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResolveTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_picker_input_resolves_deterministically_without_ai(): void
    {
        $response = $this->postJson('/api/resolve', [
            'object_type_slug' => 'klupa',
            'lat' => 43.32,
            'lng' => 21.89,
        ]);

        $response->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('used_ai', false)
            ->assertJsonPath('institution.short_name', 'JKP Mediana')
            ->assertJsonPath('confidence', 'verified_legal');

        $wheel = $response->json('wheel');
        $this->assertGreaterThanOrEqual(6, count($wheel['segments']));
        $this->assertContains(
            $wheel['target_segment_id'],
            array_column($wheel['segments'], 'id'),
            'Wheel target must be one of the rendered segments',
        );

        $this->assertDatabaseHas('lookups', [
            'input_type' => 'picker',
            'used_ai' => false,
            'resolved_rule_id' => $response->json('lookup_id') ? Lookup::find($response->json('lookup_id'))->resolved_rule_id : null,
        ]);
    }

    public function test_ambiguous_rules_fall_back_deterministically_when_ai_unavailable(): void
    {
        config(['prism.providers.anthropic.api_key' => '']);

        $response = $this->postJson('/api/resolve', [
            'object_type_slug' => 'saht-slivnik',
        ]);

        $response->assertOk()->assertJsonPath('resolved', true);
        $this->assertContains($response->json('institution.short_name'), ['JKP Naissus', 'Direkcija za izgradnju']);
    }

    public function test_priority_beats_lower_priority_on_overlap(): void
    {
        $response = $this->postJson('/api/resolve', [
            'object_type_slug' => 'kolovoz-rupa',
        ]);

        // Direkcija (priority 10) must beat Putevi Srbije (priority 0) — no AI needed.
        $response->assertOk()
            ->assertJsonPath('used_ai', false)
            ->assertJsonPath('institution.short_name', 'Direkcija za izgradnju');
    }

    public function test_free_text_without_ai_key_returns_validation_error(): void
    {
        config(['prism.providers.anthropic.api_key' => '']);

        $this->postJson('/api/resolve', ['text' => 'ne radi sijalica na banderi'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['text']);
    }

    public function test_empty_input_is_rejected(): void
    {
        $this->postJson('/api/resolve', ['lat' => 43.3, 'lng' => 21.9])
            ->assertUnprocessable();
    }

    public function test_address_round_trips_to_response_and_lookup_row(): void
    {
        $response = $this->postJson('/api/resolve', [
            'object_type_slug' => 'klupa',
            'address' => 'Bulevar Nemanjića 25',
        ]);

        $response->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('address', 'Bulevar Nemanjića 25');

        $this->assertSame(
            'Bulevar Nemanjića 25',
            Lookup::find($response->json('lookup_id'))->address,
        );
    }

    public function test_rule_hint_is_first_sentence_of_rule_notes(): void
    {
        $this->postJson('/api/resolve', ['object_type_slug' => 'klupa'])
            ->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('rule_hint', 'Klupe na javnim površinama i parkovski mobilijar');
    }

    public function test_rule_hint_is_null_for_boilerplate_notes(): void
    {
        $this->postJson('/api/resolve', ['object_type_slug' => 'kanta-kontejner'])
            ->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('rule_hint', null);
    }

    public function test_photo_with_slug_resolves_via_rule_engine_and_stores_photo(): void
    {
        Storage::fake();

        $response = $this->post('/api/resolve', [
            'object_type_slug' => 'fontana-cesma',
            'photo' => UploadedFile::fake()->image('cesma.jpg'),
        ], ['Accept' => 'application/json']);

        $response->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('used_ai', false)
            ->assertJsonPath('institution.short_name', 'JKP Mediana');

        $lookup = Lookup::find($response->json('lookup_id'));
        $this->assertSame('picker', $lookup->input_type);
        $this->assertNotNull($lookup->photo_path);
        Storage::assertExists($lookup->photo_path);
    }

    public function test_photo_only_without_ai_key_returns_photo_validation_error(): void
    {
        config(['prism.providers.anthropic.api_key' => '']);
        Storage::fake();

        $this->post('/api/resolve', [
            'photo' => UploadedFile::fake()->image('bandera.jpg'),
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photo']);
    }

    public function test_feedback_is_stored(): void
    {
        $resolve = $this->postJson('/api/resolve', ['object_type_slug' => 'klupa']);
        $lookupId = $resolve->json('lookup_id');

        $this->postJson("/api/lookups/{$lookupId}/feedback", ['feedback' => 'correct'])
            ->assertOk();

        $this->assertSame('correct', Lookup::find($lookupId)->feedback);
    }
}
