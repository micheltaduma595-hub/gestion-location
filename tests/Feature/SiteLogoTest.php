<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SiteLogo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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

    public function test_manager_can_upload_logo_up_to_5_mb(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $manager = User::factory()->create(['role' => User::ROLE_MANAGER]);

        $this->actingAs($manager)
            ->post(route('site-logo.update'), [
                'logo' => UploadedFile::fake()->image('site-logo.png')->size(5120),
            ])
            ->assertRedirect(route('site-logo.edit'))
            ->assertSessionHasNoErrors();

        $logoPath = SiteLogo::path();
        $this->assertNotNull($logoPath);
        Storage::disk('public')->assertExists($logoPath);
    }

    public function test_logo_over_5_mb_is_rejected(): void
    {
        $manager = User::factory()->create(['role' => User::ROLE_MANAGER]);

        $this->actingAs($manager)
            ->from(route('site-logo.edit'))
            ->post(route('site-logo.update'), [
                'logo' => UploadedFile::fake()->image('large-logo.png')->size(5121),
            ])
            ->assertRedirect(route('site-logo.edit'))
            ->assertSessionHasErrors(['logo']);
    }
}
