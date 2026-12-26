<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class MakeAdmin extends Command
{
    protected $signature = 'app:admin
        {--email= : The email to sign in with}
        {--name= : The name shown in the admin area}
        {--password= : Leave out to type it unseen}';

    protected $description = 'Add an admin, or give an existing one a new password';

    public function handle(): int
    {
        $email = $this->option('email') ?? text('Email', required: true);
        $user = User::firstWhere('email', $email);
        $name = $this->option('name') ?? $user?->name ?? text('Name', default: 'Admin', required: true);
        $secret = $this->option('password') ?? password('Password (at least 8 characters, with letters and numbers)', required: true);

        $check = Validator::make(
            ['email' => $email, 'name' => $name, 'password' => $secret],
            ['email' => ['required', 'email', 'max:255'], 'name' => ['required', 'max:255'], 'password' => ['required', Password::defaults()]],
        );

        if ($check->fails()) {
            foreach ($check->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $secret]);

        $this->components->info(($user ? 'Updated' : 'Added')." the admin {$email}. Sign in at ".route('login'));

        return self::SUCCESS;
    }
}
