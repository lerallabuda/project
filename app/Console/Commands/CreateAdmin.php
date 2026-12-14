<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'zenco:admin {email? : Admin email} {--name= : Display name} {--only : Demote every other admin}';

    protected $description = 'Create an admin account or promote an existing user';

    public function handle(): int
    {
        $email = $this->argument('email') ?? text('E-post', required: true);

        if (Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:255']])->fails()) {
            $this->error('Invalid email address.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->role = 'admin'; // роль не в $fillable, поэтому присваиваем явно
            $user->save();
            $this->info("User {$email} is now an admin.");
        } else {
            $name = $this->option('name') ?: text('Nimi', default: 'Admin');
            $plain = password(
                'Parool (vähemalt 8 märki)',
                required: true,
                validate: fn (string $v) => strlen($v) < 8 ? 'Vähemalt 8 märki.' : null,
            );

            $user = new User(['name' => $name, 'email' => $email, 'password' => $plain]);
            $user->role = 'admin';
            $user->save();
            $this->info("Admin {$email} created.");
        }

        if ($this->option('only')) {
            $demoted = User::where('role', 'admin')->where('id', '!=', $user->id)->update(['role' => 'user']);
            $this->info("Other admins demoted: {$demoted}.");
        }

        return self::SUCCESS;
    }
}
