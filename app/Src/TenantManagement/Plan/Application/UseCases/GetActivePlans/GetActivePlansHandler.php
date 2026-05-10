<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\GetActivePlans;

use App\TenantManagement\Plan\Application\DTOs\PlanLimitsData;
use App\TenantManagement\Plan\Application\DTOs\PlanPricingData;
use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Domain\Entity\Plan;
use App\TenantManagement\Plan\Domain\Entity\PlanPricing;
use App\TenantManagement\Plan\Domain\Enum\PlanFeature;

class GetActivePlansHandler
{
    public function __construct(
        private PlanRepositoryInterface $planRepository,
    ) {}

    /** @return GetActivePlansResponse[] */
    public function handle(GetActivePlansCommand $command): array
    {
        return array_map(
            fn (Plan $plan): GetActivePlansResponse => new GetActivePlansResponse(
                id: $plan->id(),
                name: $plan->name(),
                slug: $plan->slug(),
                description: $plan->description(),
                status: $plan->status()->value,
                features: array_map(
                    static fn (PlanFeature $feature): string => $feature->value,
                    $plan->features(),
                ),
                pricing: array_map(
                    static fn (PlanPricing $pricing): array => PlanPricingData::fromEntity($pricing)->toArray(),
                    $plan->pricing(),
                ),
                limits: PlanLimitsData::fromValueObject($plan->limits())->toArray(),
                createdAt: $plan->createdAt(),
                updatedAt: $plan->updatedAt(),
            ),
            $this->planRepository->findAllActive(),
        );
    }
}
