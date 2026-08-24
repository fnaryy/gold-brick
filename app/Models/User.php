<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Admin / reception user (used to sign in to the Filament panels).
 *
 * role = 'admin'     — full access to /admin (content, bookings, events).
 * role = 'reception' — access to /reception only (cashier + stats).
 */
class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN     = 'admin';
    public const ROLE_RECEPTION = 'reception';

    public const ROLES = [
        self::ROLE_ADMIN     => 'Администратор',
        self::ROLE_RECEPTION => 'Ресепшен (касса)',
    ];

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isReception(): bool
    {
        return $this->role === self::ROLE_RECEPTION;
    }

    /**
     * Filament panel gate: 'admin' panel — admins only, 'reception' panel —
     * reception staff or admins (owner can also use the cash register).
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin'     => $this->isAdmin(),
            'reception' => $this->isReception() || $this->isAdmin(),
            default     => false,
        };
    }
}
