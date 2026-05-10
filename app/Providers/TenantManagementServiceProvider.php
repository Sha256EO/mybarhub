<?php

declare(strict_types=1);

namespace App\Providers;

use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Infrastructure\Persistence\Repositories\CachedPlanRepository;
use App\TenantManagement\Plan\Infrastructure\Persistence\Repositories\EloquentPlanRepository;
use Illuminate\Support\ServiceProvider;

class TenantManagementServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EloquentPlanRepository::class, EloquentPlanRepository::class);

        $this->app->bind(PlanRepositoryInterface::class, CachedPlanRepository::class);
    }

    public function boot(): void {}
}
