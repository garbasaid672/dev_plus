<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_exposes_the_shared_theme_toggle_and_initialization(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('toggleTheme', false)
            ->assertSee('filament:theme:mode', false)
            ->assertSee('Basculer entre le mode clair et le mode sombre');
    }

    public function test_login_page_header_defines_the_theme_toggle_function(): void
    {
        $this->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertSee('window.toggleTheme', false)
            ->assertSee('Basculer entre le mode clair et le mode sombre');
    }

    public function test_back_office_dashboards_do_not_expose_the_theme_toggle_button(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertDontSee('toggleTheme', false);
    }
}
