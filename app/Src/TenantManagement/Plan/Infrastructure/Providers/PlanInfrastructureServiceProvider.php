<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;

class PlanInfrastructureServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->loadMigrationsFrom(
            base_path('app/Src/TenantManagement/Plan/Infrastructure/Migrations')
        );
    }
}
