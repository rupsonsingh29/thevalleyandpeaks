<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\UserRole;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }


     public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    // public function canAccessPanel(Panel $panel): bool
    // {
    //     return true; // or: return $this->is_admin;
    // }

    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, [UserRole::SuperAdmin, UserRole::SubAdmin], true);
    }

    public function getTimezone(): string
    {
        return config('app.timezone', 'UTC');
    }
}
