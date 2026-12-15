<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RenderAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class RenderAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    private array $originalEnvironment = [];

    public function test_it_creates_the_configured_admin_without_resetting_an_existing_admin_password(): void
    {
        $this->setEnvironment('RENDER_ADMIN_NAME', 'Render Admin');
        $this->setEnvironment('RENDER_ADMIN_EMAIL', 'admin@example.com');
        $this->setEnvironment('RENDER_ADMIN_PASSWORD', 'a-long-test-password');

        $seeder = new RenderAdminSeeder;
        $seeder->run();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('a-long-test-password', $admin->password));

        $this->setEnvironment('RENDER_ADMIN_PASSWORD', 'a-different-password');
        $seeder->run();

        $this->assertTrue(Hash::check('a-long-test-password', $admin->fresh()->password));
    }

    public function test_it_rejects_an_existing_non_admin_account(): void
    {
        $this->setEnvironment('RENDER_ADMIN_NAME', 'Render Admin');
        $this->setEnvironment('RENDER_ADMIN_EMAIL', 'admin@example.com');
        $this->setEnvironment('RENDER_ADMIN_PASSWORD', 'a-long-test-password');

        User::factory()->create([
            'email' => 'admin@example.com',
            'role' => User::ROLE_CLIENT,
        ]);

        $this->expectException(RuntimeException::class);
        (new RenderAdminSeeder)->run();
    }

    protected function tearDown(): void
    {
        foreach ($this->originalEnvironment as $key => $value) {
            if ($value === false) {
                putenv($key);
                unset($_ENV[$key], $_SERVER[$key]);
            } else {
                putenv("$key=$value");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }

        parent::tearDown();
    }

    private function setEnvironment(string $key, string $value): void
    {
        if (! array_key_exists($key, $this->originalEnvironment)) {
            $this->originalEnvironment[$key] = getenv($key);
        }

        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}
