<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\DashboardCustomization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_header_has_a_login_button_to_the_filament_login_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('filament.admin.auth.login'), false)
            ->assertSee('Login');
    }

    public function test_filament_login_page_displays_the_storefront_header_and_footer(): void
    {
        $this->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertSee('Sarah')
            ->assertSee('Luxury')
            ->assertSee('Contemporary Oriental Editorial Luxury');
    }

    public function test_storefront_chrome_is_not_displayed_on_other_back_office_pages(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertDontSee('Contemporary Oriental Editorial Luxury');
    }

    public function test_back_office_brand_name_comes_from_the_personalization_settings(): void
    {
        $customization = app(DashboardCustomization::class);
        $settings = $customization->all();
        $settings['brand_name'] = 'MAISON TEST';
        $customization->save($settings);

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('MAISON TEST');
    }
}
