<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'birth_date', 'neighborhood', 'phone_number', 'photo', 'role', 'nom'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasAvatar
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_ASSISTANT = 'assistant';

    public const ROLE_SUPERVISOR = 'superviseur';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => self::ROLE_ADMIN,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'profile_completed_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'phone_number' => 'string',
            'photo' => 'string',
        ];
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() || $this->isAssistant();
    }

    public function getAvatarUrl(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isAssistant(): bool
    {
        return in_array($this->role, [self::ROLE_ASSISTANT, self::ROLE_SUPERVISOR], true);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function menuAccess(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'admin_assistant_menu_access', 'admin_id', 'menu_id')
            ->withTimestamps();
    }
}
