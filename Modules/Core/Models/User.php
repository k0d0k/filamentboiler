<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Laravel\Sanctum\HasApiTokens;
use Modules\Acl\Concerns\HasPermissions;
use Modules\Acl\Concerns\HasRoles;
use Modules\Audit\Concerns\Auditable;
use Modules\Tenant\Models\Tenant;

/**
 * Single user model shared by the central DB (super admin, operator) and every
 * tenant DB (tenant admin, teacher, student, ...). Which roles a user may hold
 * is scoped by the database they live in.
 */
class User extends Authenticatable implements FilamentUser, HasAvatar
{
    use Auditable;
    use HasApiTokens;
    use HasFactory;
    use HasPermissions;
    use HasRoles;
    use Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'phone', 'password', 'avatar',
        'locale', 'skin', 'theme_mode', 'is_active', 'tenant_id', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Tenant this user belongs to (central DB column only; null for central users).
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar
            ? (str_starts_with($this->avatar, 'http') ? $this->avatar : asset('storage/'.$this->avatar))
            : null;
    }

    /**
     * Central panel -> central users. Tenant panel -> tenant users.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->hasAnyRole(['super_admin', 'operator']),
            'tenant' => $this->roles()->where('scope', 'tenant')->exists(),
            default => false,
        };
    }
}
