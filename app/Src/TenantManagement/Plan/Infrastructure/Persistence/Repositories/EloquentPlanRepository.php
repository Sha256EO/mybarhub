<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Persistence\Repositories;

use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Domain\Entity\Plan;
use App\TenantManagement\Plan\Domain\Entity\PlanPricing;
use App\TenantManagement\Plan\Domain\Enum\PlanStatus;
use App\TenantManagement\Plan\Infrastructure\Persistence\Mappers\PlanMapper;
use App\TenantManagement\Plan\Infrastructure\Persistence\Models\PlanFeatureModel;
use App\TenantManagement\Plan\Infrastructure\Persistence\Models\PlanModel;
use App\TenantManagement\Plan\Infrastructure\Persistence\Models\PlanPricingModel;
use Illuminate\Support\Facades\DB;

class EloquentPlanRepository implements PlanRepositoryInterface
{
    public function findById(string $id): ?Plan
    {
        $model = PlanModel::with(['pricing', 'features'])->find($id);

        if ($model === null) {
            return null;
        }

        return PlanMapper::toDomain($model);
    }

    public function findBySlug(string $slug): ?Plan
    {
        $model = PlanModel::with(['pricing', 'features'])->where('slug', $slug)->first();

        if ($model === null) {
            return null;
        }

        return PlanMapper::toDomain($model);
    }

    public function findByStatus(PlanStatus $status): array
    {
        return PlanModel::with(['pricing', 'features'])
            ->where('status', $status->value)
            ->orderBy('created_at')
            ->get()
            ->map(static fn (PlanModel $model): Plan => PlanMapper::toDomain($model))
            ->all();
    }

    public function findAllActive(): array
    {
        return PlanModel::with(['pricing', 'features'])
            ->where('status', PlanStatus::Active->value)
            ->orderBy('created_at')
            ->get()
            ->map(static fn (PlanModel $model): Plan => PlanMapper::toDomain($model))
            ->all();
    }

    public function existsBySlug(string $slug, ?string $excludeId = null): bool
    {
        $query = PlanModel::query()->where('slug', $slug);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function save(Plan $plan): void
    {
        DB::transaction(function () use ($plan): void {
            PlanModel::updateOrCreate(
                ['id' => $plan->id()],
                PlanMapper::toPersistence($plan),
            );

            $currentPricingIds = array_map(
                static fn (PlanPricing $pricing): string => $pricing->id(),
                $plan->pricing(),
            );

            PlanPricingModel::query()
                ->where('plan_id', $plan->id())
                ->when(
                    $currentPricingIds !== [],
                    static fn ($query) => $query->whereNotIn('id', $currentPricingIds),
                )
                ->delete();

            foreach ($plan->pricing() as $pricing) {
                PlanPricingModel::updateOrCreate(
                    ['id' => $pricing->id()],
                    PlanMapper::pricingToPersistence($pricing),
                );
            }

            PlanFeatureModel::query()->where('plan_id', $plan->id())->delete();

            foreach ($plan->features() as $feature) {
                PlanFeatureModel::query()->create(
                    PlanMapper::featureToPersistence($plan->id(), $feature),
                );
            }
        });
    }

    public function delete(string $id): void
    {
        PlanModel::query()->where('id', $id)->delete();
    }
}
