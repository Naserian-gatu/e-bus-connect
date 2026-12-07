<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Maps Laravel authentication onto the existing `users` table
 * (UserID, FullName, Email, Phone, PasswordHash, Role, CreatedAt).
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'Admin';
    public const ROLE_USER = 'User';

    protected $table = 'users';
    protected $primaryKey = 'UserID';

    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = null;

    protected $fillable = ['FullName', 'Email', 'Phone', 'PasswordHash', 'Role'];

    protected $hidden = ['PasswordHash', 'remember_token'];

    protected function casts(): array
    {
        return [
            'PasswordHash' => 'hashed',
            'CreatedAt' => 'datetime',
        ];
    }

    /** Column Laravel reads and rehashes the password from. */
    public function getAuthPasswordName(): string
    {
        return 'PasswordHash';
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->Email;
    }

    public function routeNotificationForMail(): string
    {
        return $this->Email;
    }

    public function trips(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Trip::class, 'UserID', 'UserID');
    }

    public function wallet(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Wallet::class, 'UserID', 'UserID');
    }

    public function isAdmin(): bool
    {
        return $this->Role === self::ROLE_ADMIN;
    }

    /** Route name of this user's landing page after login. */
    public function homeRoute(): string
    {
        return $this->isAdmin() ? 'admin.dashboard' : 'user.dashboard';
    }

    /**
     * Lets views use $user->name like a standard Laravel user.
     * (No `email()` accessor: Eloquent matches accessors case-insensitively,
     * so it would shadow the real `Email` column. Use $user->Email.)
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->FullName);
    }
}
