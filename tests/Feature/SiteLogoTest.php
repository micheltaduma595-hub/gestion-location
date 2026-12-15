<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SiteLogo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_manager_can_open_logo_settings_without_a_database_settings_table(): void
    {
        $manager = User::factory()->create(['role' => 'gestionnaire']);

        $response = $this->actingAs($manager)->get(route('site-logo.edit'));

        $response->assertOk()
            ->assertSee('Choisir une image depuis votre ordinateur');
    }

    public function test_custom_site_logo_can_be_removed(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('public')->put('logos/system-logo.png', 'image');
        SiteLogo::savePath('logos/system-logo.png');
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($client)
            ->delete(route('site-logo.destroy'))
            ->assertForbidden();

        $manager = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $this->actingAs($manager)
            ->delete(route('site-logo.destroy'))
            ->assertRedirect(route('site-logo.edit'));

        Storage::disk('public')->assertMissing('logos/system-logo.png');
        $this->assertNull(SiteLogo::path());

        $this->actingAs($client)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('GestionLoyer')
            ->assertSee('id="clientSidebar"', false)
            ->assertSee('Navigation principale')
            ->assertSee('Paramètres de l’application')
            ->assertSee('Réclamations / Maintenance')
            ->assertDontSee('alt="Logo du site"', false);
    }
}
