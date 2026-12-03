<?php

namespace Modules\Menu\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Models\BaseModel;

class MenuGroup extends BaseModel
{
    protected $table = 'menu_groups';

    protected $fillable = ['name', 'slug', 'icon', 'sort', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'menu_group_id')->whereNull('parent_id')->orderBy('sort');
    }

    public function allItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'menu_group_id')->orderBy('sort');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
