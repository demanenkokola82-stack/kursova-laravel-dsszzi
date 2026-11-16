<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Користувач системи: військовослужбовець (user) або адміністратор (admin).
 * Поле role НЕ входить до $fillable, тому його неможливо змінити масовим
 * присвоєнням (наприклад, через форму реєстрації).
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    protected $attributes = [
        'role' => self::ROLE_USER,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** Курси, створені користувачем (адміністратором). */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'created_by');
    }

    /** Заявки, подані користувачем. */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
