<?php

namespace Modules\Acl\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Core\Models\BaseModel;

class Role extends BaseModel
{
    protected $table = 'roles';

    protected $fillable = ['name', 'slug', 'guard_name', 'scope', 'is_system', 'description'];

    protected $casts = [
        'is_system' => 'boolean',
    ];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_has_permissions', 'role_id', 'permission_id');
    }

    public function isCentral(): bool
    {
        return $this->scope === 'central';
    }

    public function isTenant(): bool
    {
        return $this->scope === 'tenant';
    }
}
