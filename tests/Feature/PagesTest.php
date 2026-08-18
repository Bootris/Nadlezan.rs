<?php

namespace Tests\Feature;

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
}
