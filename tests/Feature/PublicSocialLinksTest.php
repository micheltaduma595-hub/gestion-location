<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSocialLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_social_links_are_available_on_each_public_page(): void
    {
        foreach (['home', 'services', 'apropos', 'contact'] as $page) {
            $this->get(route($page))
                ->assertOk()
                ->assertSee('href="https://www.facebook.com/mec.michel.2025"', false)
                ->assertSee('href="https://www.instagram.com/micheltaduma/"', false)
                ->assertSee('href="https://wa.me/243830885323"', false)
                ->assertSee('bi-youtube', false)
                ->assertSee('bi-twitter-x', false)
                ->assertSee('YouTube, compte à venir')
                ->assertSee('X, compte à venir')
                ->assertSee('aria-label="Réseaux sociaux"', false);
        }
    }
}
