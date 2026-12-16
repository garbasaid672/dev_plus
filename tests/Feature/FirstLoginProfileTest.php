<?php

namespace Tests\Feature;

use App\Filament\Pages\Comptes;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FirstLoginProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_is_redirected_to_profile_completion_on_first_back_office_visit(): void
    {
        $assistant = User::factory()->create(['role' => User::ROLE_ASSISTANT]);

        $this->actingAs($assistant)
            ->get('/admin')
            ->assertRedirect(route('assistant.profile.edit'));

        $this->actingAs($assistant)
            ->get(route('assistant.profile.edit'))
            ->assertOk()
            ->assertSee('Modifier mon compte')
            ->assertSee('Première connexion');
    }

    public function test_admin_is_never_redirected_to_assistant_profile_completion(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('assistant.profile.edit'))
            ->assertForbidden();
    }

    public function test_completing_the_profile_updates_the_account_seen_by_the_admin(): void
    {
        $admin = User::factory()->create();
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
            'name' => 'Ancien Nom',
        ]);

        $admin->menuAccess()->attach(Menu::query()->where('name', 'Accueil')->sole());

        $this->actingAs($assistant)
            ->put(route('assistant.profile.update'), [
                'name' => 'Nouveau Nom Assistant',
                'email' => 'nouveau-email@example.com',
                'phone_number' => '+229 97 00 00 00',
            ])
            ->assertRedirect('/admin');

        $assistant->refresh();

        $this->assertSame('Nouveau Nom Assistant', $assistant->name);
        $this->assertSame('nouveau-email@example.com', $assistant->email);
        $this->assertNotNull($assistant->profile_completed_at);

        // Le profil est complété : plus de redirection forcée.
        $this->actingAs($assistant)
            ->get('/admin')
            ->assertOk();

        // L’admin voit immédiatement le compte mis à jour.
        Livewire::actingAs($admin)
            ->test(Comptes::class)
            ->assertCanSeeTableRecords([$assistant])
            ->assertSee('Nouveau Nom Assistant');
    }
}
