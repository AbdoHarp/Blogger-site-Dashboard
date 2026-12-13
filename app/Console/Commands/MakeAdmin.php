<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin {email : Email of the admin account}';

    protected $description = 'Create an admin account, or give admin rights to an existing user';

    public function handle(): int
    {
        $email = $this->argument('email');

        if (Validator::make(['email' => $email], ['email' => 'required|email'])->fails()) {
            $this->error('Please give a valid email address.');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update(['role_as' => 1]);
            $this->info("{$email} is now an admin.");
            return self::SUCCESS;
        }

        $name = $this->ask('Name');
        $password = $this->secret('Password (at least 8 characters)');

        if (!$name || strlen((string) $password) < 8) {
            $this->error('A name and a password of at least 8 characters are required.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role_as' => 1,
        ]);

        $this->info("Admin account {$email} created.");
        return self::SUCCESS;
    }
}
