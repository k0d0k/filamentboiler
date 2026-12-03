<?php

namespace Modules\Audit\Observers;

use Illuminate\Database\Eloquent\Model;
use Modules\Audit\Models\AuditLog;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'created', null, $this->clean($model, $model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        $old = $this->clean($model, $model->getOriginal());
        $new = $this->clean($model, $model->getAttributes());

        $changed = collect($new)->filter(fn ($value, $key) => array_key_exists($key, $old) && $old[$key] !== $value);

        if ($changed->isEmpty()) {
            return;
        }

        $this->record(
            $model,
            'updated',
            collect($old)->only($changed->keys())->all(),
            $changed->all(),
        );
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'deleted', $this->clean($model, $model->getAttributes()), null);
    }

    public function restored(Model $model): void
    {
        $this->record($model, 'restored', null, $this->clean($model, $model->getAttributes()));
    }

    protected function record(Model $model, string $event, ?array $old, ?array $new): void
    {
        try {
            $request = request();
            $user = auth()->user();

            AuditLog::query()->create([
                'user_id' => $user?->getKey(),
                'user_name' => $user?->name,
                'event' => $event,
                'auditable_type' => $model->getMorphClass(),
                'auditable_id' => $model->getKey(),
                'old_values' => $old,
                'new_values' => $new,
                'url' => $request?->fullUrl(),
                'ip_address' => $request?->ip(),
                'user_agent' => substr((string) $request?->userAgent(), 0, 255),
                'tenant_id' => $model->getAttribute('tenant_id'),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Never let auditing break the request (e.g. before migrations run).
        }
    }

    protected function clean(Model $model, array $attributes): array
    {
        return collect($attributes)
            ->except($model->auditExcluded())
            ->all();
    }
}
