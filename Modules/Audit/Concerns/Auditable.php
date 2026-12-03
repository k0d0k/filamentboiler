<?php

namespace Modules\Audit\Concerns;

use Modules\Audit\Observers\AuditObserver;

/**
 * Attach to any model to record create/update/delete/restore events in the
 * shared audit_logs table.
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        // Register the observer only once the model has finished booting.
        // Calling observe() during boot would re-instantiate the model and
        // trigger a re-entrant boot (LogicException).
        static::whenBooted(function (): void {
            static::observe(AuditObserver::class);
        });
    }

    /**
     * Attributes that should never be written to the audit trail.
     *
     * @return array<int, string>
     */
    public function auditExcluded(): array
    {
        return array_merge(
            ['password', 'remember_token', 'updated_at', 'created_at'],
            property_exists($this, 'auditExclude') ? $this->auditExclude : [],
        );
    }
}
