<?php

namespace Modules\Tenant\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Support\TenantManager;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the active tenant for a request and switches the default database
 * connection to the tenant database.
 *
 * Resolution order: host/domain -> ?tenant=slug -> session -> fallback.
 */
class InitializeTenancy
{
    public function __construct(protected TenantManager $manager) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolve($request);

        if (! $tenant) {
            abort(404, 'Tenant tidak ditemukan. Hubungi administrator.');
        }

        if (! $tenant->isProvisioned()) {
            abort(503, 'Tenant belum selesai diprovisioning.');
        }

        $this->manager->connect($tenant);

        return $next($request);
    }

    protected function resolve(Request $request): ?Tenant
    {
        $host = $request->getHost();

        $tenant = Tenant::query()->where('domain', $host)->first();

        if (! $tenant && $slug = $request->query('tenant')) {
            $tenant = Tenant::query()->where('slug', $slug)->first();
        }

        if (! $tenant && $request->hasSession() && $id = $request->session()->get('tenant_id')) {
            $tenant = Tenant::query()->find($id);
        }

        if (! $tenant && config('tenancy.fallback')) {
            $tenant = Tenant::query()->where('status', 'active')->orderBy('id')->first();
        }

        return $tenant;
    }
}
