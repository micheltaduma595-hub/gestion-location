<?php

namespace Tests\Feature;

use App\Models\House;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HouseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_sees_all_houses_and_missing_photos_have_a_clear_placeholder(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create(['role' => User::ROLE_MANAGER]);

        House::create([
            'user_id' => $manager->id,
            'title' => 'Maison disponible',
            'description' => 'Maison avec une photo manquante.',
            'price' => 340,
            'address' => 'Kambali',
            'image' => 'houses/missing.jpg',
            'status' => 'disponible',
        ]);
        House::create([
            'user_id' => $manager->id,
            'title' => 'Maison louée',
            'description' => 'Maison actuellement louée.',
            'price' => 450,
            'address' => 'Centre Ville',
            'status' => 'louee',
        ]);

        $this->actingAs($manager)
            ->get(route('houses.index'))
            ->assertOk()
            ->assertSee('Gestion des maisons')
            ->assertSee('Maison disponible')
            ->assertSee('Maison louée')
            ->assertSee('Disponible')
            ->assertSee('Louée')
            ->assertSee('aria-label="Photo non disponible"', false)
            ->assertDontSee('alt="House Image"', false);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Photo non disponible"', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('linear-gradient(135deg, #0b1c3c 0%, #173868 50%, #1e4b87 100%)')
            ->assertSee('class="catalogue-section flex-grow-1"', false)
            ->assertSee('background: linear-gradient(145deg, #10264a 0%, #173868 100%)')
            ->assertSee('filter: blur(5px);')
            ->assertSee('transform: scale(1.1);')
            ->assertSee('min-height: 68vh')
            ->assertSee('height: 180px')
            ->assertSee('downloads/gestion-loyer.apk')
            ->assertSee('Télécharger l’application Android')
            ->assertSee('Logements disponibles')
            ->assertSee('Consultez les logements disponibles')
            ->assertSee('Disponible')
            ->assertSee('Photo non disponible')
            ->assertDontSee('photo-1568605117036-5fe5e7bab0b7');
    }

    public function test_manager_can_replace_a_house_photo_from_the_edit_form(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create(['role' => User::ROLE_MANAGER]);
        Storage::disk('public')->put('houses/old.jpg', 'ancienne photo');
        $house = House::create([
            'user_id' => $manager->id,
            'title' => 'Ancien titre',
            'description' => 'Ancienne description.',
            'price' => 340,
            'address' => 'Kambali',
            'image' => 'houses/old.jpg',
            'status' => 'disponible',
        ]);

        $this->actingAs($manager)
            ->get(route('houses.edit', $house))
            ->assertOk()
            ->assertSee('name="title"', false)
            ->assertSee('name="address"', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="image"', false)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->put(route('houses.update', $house), [
            'title' => 'Nouveau titre',
            'description' => 'Nouvelle description.',
            'price' => 500,
            'address' => 'Centre Ville',
            'image' => UploadedFile::fake()->image('nouvelle-maison.png'),
        ])->assertRedirect(route('houses.index'));

        $house->refresh();
        $this->assertSame('Nouveau titre', $house->title);
        $this->assertSame('Nouvelle description.', $house->description);
        $this->assertSame('Centre Ville', $house->address);
        $this->assertNotSame('houses/old.jpg', $house->image);
        Storage::disk('public')->assertMissing('houses/old.jpg');
        Storage::disk('public')->assertExists($house->image);
    }
}
