<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZoneResolutionTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_point_in_medijana_activates_the_zone_rule(): void
    {
        // Trg kralja Milana — inside the GO Medijana boundary polygon.
        $this->postJson('/api/resolve', [
            'object_type_slug' => 'decije-igraliste',
            'lat' => 43.3209,
            'lng' => 21.8958,
        ])
            ->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('used_ai', false)
            ->assertJsonPath('zone', 'GO Medijana')
            ->assertJsonPath('institution.short_name', 'GO Medijana');
    }

    public function test_point_outside_all_zones_falls_back_to_city_wide_rule(): void
    {
        $this->postJson('/api/resolve', [
            'object_type_slug' => 'decije-igraliste',
            'lat' => 44.8125, // Beograd — outside every Niš zone
            'lng' => 20.4612,
        ])
            ->assertOk()
            ->assertJsonPath('resolved', true)
            ->assertJsonPath('zone', null)
            ->assertJsonPath('institution.short_name', 'JKP Mediana');
    }
}
