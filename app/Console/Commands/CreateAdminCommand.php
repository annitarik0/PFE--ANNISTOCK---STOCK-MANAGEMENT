<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateAdminCommand extends Command
{
    protected $signature = 'app:create-admin
                            {--email= : Admin email (defaults to ADMIN_EMAIL in .env)}
                            {--name=Admin : Display name}';

    protected $description = 'Create an admin account. The password comes from ADMIN_PASSWORD or is generated and shown once.';

    public function handle(): int
    {
        $email = $this->option('email') ?: env('ADMIN_EMAIL');

        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Give a valid email with --email or set ADMIN_EMAIL in .env.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->warn("A user with {$email} already exists. Use app:reset-admin-password to change the password.");

            return self::FAILURE;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        User::create([
            'name' => $this->option('name'),
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);

        $this->info("Admin created: {$email}");

        if (! env('ADMIN_PASSWORD')) {
            $this->line("Generated password (shown once, store it safely): {$password}");
        }

        return self::SUCCESS;
    }
}
