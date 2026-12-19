<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeDean extends Command
{
    protected $signature = 'learniq:make-dean {name} {email} {password}';

    protected $description = 'Create a dean account (use this instead of seeding demo data in production)';

    public function handle(): int
    {
        if (User::where('email', $this->argument('email'))->exists()) {
            $this->error('A user with that email already exists.');

            return self::FAILURE;
        }

        if (strlen($this->argument('password')) < 8) {
            $this->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        User::create([
            'name' => $this->argument('name'),
            'email' => $this->argument('email'),
            'password' => $this->argument('password'),
            'role' => 'dean',
        ]);

        $this->info('Dean account created.');

        return self::SUCCESS;
    }
}
