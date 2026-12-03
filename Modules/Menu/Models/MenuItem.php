<?php

namespace Modules\Menu\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Models\BaseModel;

class MenuItem extends BaseModel
{
    protected $table = 'menu_items';

    protected $fillable = [
        'menu_group_id', 'parent_id', 'label', 'url', 'route', 'icon',
        'type', 'permission', 'sort', 'is_active', 'target',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(MenuGroup::class, 'menu_group_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
