<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Uloge u panelu: admin vidi sve, urednik puni bazu ali ne dira naloge ni
 * podešavanja, nalog bez uloge ne ulazi u panel.
 */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    // Prva Feature klasa u nizu osvežava bazu — seeduj je da ostale zadrže podatke.
    protected bool $seed = true;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function editor(): User
    {
        return User::factory()->create(['role' => User::ROLE_EDITOR]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_open_users_and_settings(): void
    {
        $admin = $this->admin();

        foreach (['/admin', '/admin/users', '/admin/users/create', '/admin/manage-settings'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_editor_can_fill_the_database_but_not_manage_users_or_settings(): void
    {
        $editor = $this->editor();

        foreach (['/admin', '/admin/institutions', '/admin/jurisdiction-rules', '/admin/streets'] as $url) {
            $this->actingAs($editor)->get($url)->assertOk();
        }

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/manage-settings')->assertForbidden();
    }

    public function test_users_without_a_panel_role_cannot_access_admin(): void
    {
        $user = User::factory()->create(['role' => 'none']);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_settings_are_cached_and_shared_with_the_frontend(): void
    {
        Setting::set('site_name', 'Nadležan test');
        Setting::set('footer_note', 'Futer iz panela');

        $this->assertSame('Nadležan test', Setting::get('site_name'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Futer iz panela', false);
    }
}
