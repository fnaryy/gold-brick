<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Interactive helper to create a Filament admin or reception user.
 *
 * Usage: php artisan admin:create
 *        php artisan admin:create --role=reception
 */
class CreateAdmin extends Command
{
    protected $signature   = 'admin:create
                                {--name= : Имя}
                                {--username= : Логин (для входа в /admin или /reception)}
                                {--email= : Email}
                                {--password= : Пароль}
                                {--role= : Роль (admin или reception)}';
    protected $description = 'Создать пользователя с доступом к /admin или /reception Голд Брикс';

    public function handle(): int
    {
        $name     = $this->option('name')     ?: $this->ask('Имя');
        $username = $this->option('username') ?: $this->ask('Логин (для входа)');
        $email    = $this->option('email')    ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Пароль (минимум 6 символов)');
        $role     = $this->option('role') ?: $this->choice(
            'Роль',
            array_keys(User::ROLES),
            User::ROLE_ADMIN
        );

        $validator = Validator::make(compact('name', 'username', 'email', 'password', 'role'), [
            'name'     => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name'     => $name,
            'username' => $username,
            'email'    => $email,
            'password' => Hash::make($password),
            'role'     => $role,
        ]);

        $panel = $role === User::ROLE_RECEPTION ? '/reception' : '/admin';
        $this->info("Готово. Пользователь #{$user->id} создан — войдите на {$panel} как {$user->username}.");

        return self::SUCCESS;
    }
}
