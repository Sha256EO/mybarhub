<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Persistence\Mappers;

use App\TenantManagement\Plan\Domain\Entity\Plan;
use App\TenantManagement\Plan\Domain\Entity\PlanPricing;
use App\TenantManagement\Plan\Domain\Enum\BillingCycle;
use App\TenantManagement\Plan\Domain\Enum\PlanFeature;
use App\TenantManagement\Plan\Domain\Enum\PlanStatus;
use App\TenantManagement\Plan\Domain\ValueObject\PlanLimits;
use App\TenantManagement\Plan\Infrastructure\Persistence\Models\PlanModel;
use Illuminate\Support\Str;

final class PlanMapper
{
    public static function toDomain(PlanModel $model): Plan
    {
        $limits = new PlanLimits(
            maxBranches: $model->limit_max_branches,
            maxEmployees: $model->limit_max_employees,
            maxMenuItems: $model->limit_max_menu_items,
            maxTablesPerBranch: $model->limit_max_tables_per_branch,
            maxMonthlyOrders: $model->limit_max_monthly_orders,
            storageGb: $model->limit_storage_gb,
        );

        $features = [];
        foreach ($model->features as $featureModel) {
            $features[] = PlanFeature::from($featureModel->feature);
        }

        $pricing = [];
        foreach ($model->pricing as $pricingModel) {
            $pricing[] = new PlanPricing(
                planId: $pricingModel->plan_id,
                billingCycle: BillingCycle::from($pricingModel->billing_cycle),
                amountInCents: (int) round(((float) $pricingModel->amount) * 100),
                currency: $pricingModel->currency,
                trialDays: $pricingModel->trial_days,
                id: $pricingModel->id,
                createdAt: $pricingModel->created_at?->toDateTimeImmutable(),
                updatedAt: $pricingModel->updated_at?->toDateTimeImmutable(),
            );
        }

        return new Plan(
            name: $model->name,
            slug: $model->slug,
            description: $model->description,
            limits: $limits,
            status: PlanStatus::from($model->status),
            features: $features,
            pricing: $pricing,
            id: $model->id,
            createdAt: $model->created_at->toDateTimeImmutable(),
            updatedAt: $model->updated_at->toDateTimeImmutable(),
        );
    }

    /** @return array<string, string|int> */
    public static function toPersistence(Plan $plan): array
    {
        return [
            'id' => $plan->id(),
            'name' => $plan->name(),
            'slug' => $plan->slug(),
            'description' => $plan->description(),
            'status' => $plan->status()->value,
            'limit_max_branches' => $plan->limits()->maxBranches,
            'limit_max_employees' => $plan->limits()->maxEmployees,
            'limit_max_menu_items' => $plan->limits()->maxMenuItems,
            'limit_max_tables_per_branch' => $plan->limits()->maxTablesPerBranch,
            'limit_max_monthly_orders' => $plan->limits()->maxMonthlyOrders,
            'limit_storage_gb' => $plan->limits()->storageGb,
        ];
    }

    /** @return array<string, string|int> */
    public static function pricingToPersistence(PlanPricing $pricing): array
    {
        return [
            'id' => $pricing->id(),
            'plan_id' => $pricing->planId(),
            'billing_cycle' => $pricing->billingCycle()->value,
            'amount' => number_format($pricing->amountInCents() / 100, 2, '.', ''),
            'currency' => $pricing->currency(),
            'trial_days' => $pricing->trialDays(),
        ];
    }

    /** @return array<string, string> */
    public static function featureToPersistence(string $planId, PlanFeature $feature): array
    {
        return [
            'id' => (string) Str::uuid(),
            'plan_id' => $planId,
            'feature' => $feature->value,
        ];
    }
}
