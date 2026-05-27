<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Interactive helper to create a Filament admin user.
 *
 * Usage: php artisan admin:create
 */
class CreateAdmin extends Command
{
    protected $signature   = 'admin:create
                                {--name= : Имя администратора}
                                {--email= : Email}
                                {--password= : Пароль}';
    protected $description = 'Создать пользователя с доступом к админ-панели COLD Bricks';

    public function handle(): int
    {
        $name     = $this->option('name')     ?: $this->ask('Имя');
        $email    = $this->option('email')    ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Пароль (минимум 8 символов)');

        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
        ]);

        $this->info("Готово. Админ #{$user->id} создан — войдите на /admin как {$user->email}.");

        return self::SUCCESS;
    }
}
