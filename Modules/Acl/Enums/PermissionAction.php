<?php

namespace Modules\Acl\Enums;

/**
 * The canonical CRUD+ permission actions available to every resource.
 */
enum PermissionAction: string
{
    case Create = 'create';
    case Read = 'read';
    case Update = 'update';
    case Delete = 'delete';
    case View = 'view';
    case Export = 'export';

    public function label(): string
    {
        return match ($this) {
            self::Create => 'Create',
            self::Read => 'Read',
            self::Update => 'Update',
            self::Delete => 'Delete',
            self::View => 'View',
            self::Export => 'Export',
        };
    }

    /**
     * Map an action to its policy ability name.
     */
    public function ability(): string
    {
        return match ($this) {
            self::Create => 'create',
            self::Read => 'viewAny',
            self::Update => 'update',
            self::Delete => 'delete',
            self::View => 'view',
            self::Export => 'export',
        };
    }
}
