<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Audit\Concerns\Auditable;

/**
 * Shared base model: timestamped, soft-deletable and audited. Domain models
 * extend this so the audit trail works consistently with zero extra wiring.
 *
 * Models follow the currently active connection: the central database by
 * default, or the tenant database once tenancy has been initialised.
 */
abstract class BaseModel extends Model
{
    use Auditable;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
