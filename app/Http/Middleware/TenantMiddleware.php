<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Services\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function __construct(private TenantManager $manager) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = Tenant::where('slug', $request->route('tenant'))->firstOrFail();

        $this->manager->set($tenant);

        // Share with all views rendered in this request
        view()->share('currentTenant', $tenant);

        // Auto-inject {tenant} into all route() calls — no view changes needed
        URL::defaults(['tenant' => $tenant->slug]);

        // Remove the {tenant} segment from route parameters so it isn't
        // passed positionally to controller methods via array_values().
        $request->route()->forgetParameter('tenant');

        return $next($request);
    }
}
