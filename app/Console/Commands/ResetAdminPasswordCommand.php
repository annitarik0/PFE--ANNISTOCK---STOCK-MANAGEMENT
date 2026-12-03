<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ResetAdminPasswordCommand extends Command
{
    protected $signature = 'app:reset-admin-password {email : Email of the account to reset}';

    protected $description = 'Give an account a new random password and show it once.';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user with that email.');

            return self::FAILURE;
        }

        $password = Str::password(16);
        $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();

        $this->info("Password reset for {$user->email}.");
        $this->line("New password (shown once, store it safely): {$password}");

        return self::SUCCESS;
    }
}
