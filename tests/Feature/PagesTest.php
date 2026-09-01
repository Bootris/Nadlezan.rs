<?php

namespace Tests\Feature;

use App\Models\JurisdictionRule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_home_page_renders_with_object_types(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('objectTypes', false)
            ->assertSee('institutions', false);
    }

    public function test_stats_and_static_pages_render(): void
    {
        foreach (['/statistika', '/o-projektu', '/metodologija', '/disclaimer'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_panel_login_page_renders(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_legal_acts_and_rule_edit_pages_render(): void
    {
        $admin = User::where('email', 'admin@nadlezan.rs')->firstOrFail();
        $rule = JurisdictionRule::firstOrFail();

        $this->actingAs($admin)->get('/admin/legal-acts')->assertOk();
        // Edit page renders the LegalActsRelationManager below the form.
        $this->actingAs($admin)->get("/admin/jurisdiction-rules/{$rule->id}/edit")->assertOk();
    }
}
