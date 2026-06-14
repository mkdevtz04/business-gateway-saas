<?php

namespace App\Providers;

use App\Services\PlanLimitService;
use App\Services\TenantManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantManager::class);
        $this->app->singleton(PlanLimitService::class);
    }

    public function boot(): void
    {
        //
    }
}
