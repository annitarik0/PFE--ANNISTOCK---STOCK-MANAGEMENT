<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Creates the first admin from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
 * With no password set, a random one is generated and printed once.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@annistock.test');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Admin {$email} already exists, skipped.");

            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        User::create([
            'name' => 'Admin',
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);

        $this->command?->info("Admin created: {$email}");
        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Generated password (shown once): {$password}");
        }
    }
}
