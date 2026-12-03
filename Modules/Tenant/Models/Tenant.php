<?php

namespace Modules\Tenant\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Models\BaseModel;
use Modules\Core\Models\User;

/**
 * A tenant (a school) lives in the central database. Its operational data is
 * stored in a dedicated database created during provisioning.
 */
class Tenant extends BaseModel
{
    protected $connection = 'central';

    protected $table = 'tenants';

    protected $fillable = [
        'name', 'slug', 'domain', 'database', 'status',
        'admin_name', 'admin_email', 'admin_username', 'meta', 'provisioned_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'provisioned_at' => 'datetime',
    ];

    /**
     * Users belonging to this tenant (central reference; login happens in the
     * tenant DB using the same email/username).
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function isProvisioned(): bool
    {
        return $this->status === 'active' && filled($this->provisioned_at);
    }

    /**
     * Absolute path to the sqlite database file for this tenant.
     */
    public function databasePath(): string
    {
        return rtrim(config('tenancy.database_path'), '/').'/'.$this->database;
    }
}
