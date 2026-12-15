<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class RenderAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) env('RENDER_ADMIN_NAME'));
        $email = strtolower(trim((string) env('RENDER_ADMIN_EMAIL')));
        $password = (string) env('RENDER_ADMIN_PASSWORD');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            throw new RuntimeException('Configurez un nom, une adresse e-mail valide et un mot de passe administrateur d’au moins 12 caractères dans Render.');
        }

        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser) {
            if ($existingUser->role !== User::ROLE_ADMIN) {
                throw new RuntimeException('L’adresse e-mail administrateur existe déjà avec un rôle non administrateur.');
            }

            return;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'role' => User::ROLE_ADMIN,
        ]);
    }
}
