<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin {email : The email of the user to promote}';
    protected $description = 'Promote a user to admin by email';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error("User with email '{$this->argument('email')}' not found.");
            return self::FAILURE;
        }

        if ($user->is_admin) {
            $this->info("{$user->name} is already an admin.");
            return self::SUCCESS;
        }

        $user->update(['is_admin' => true]);
        $this->info("✓ {$user->name} ({$user->email}) is now an admin.");

        return self::SUCCESS;
    }
}
