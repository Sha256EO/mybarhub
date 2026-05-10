<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\GetPlanById;

use App\TenantManagement\Plan\Application\DTOs\PlanLimitsData;
use App\TenantManagement\Plan\Application\DTOs\PlanPricingData;
use App\TenantManagement\Plan\Application\Exceptions\PlanNotFoundException;
use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Domain\Entity\PlanPricing;
use App\TenantManagement\Plan\Domain\Enum\PlanFeature;

class GetPlanByIdHandler
{
    public function __construct(
        private PlanRepositoryInterface $planRepository,
    ) {}

    public function handle(GetPlanByIdCommand $command): GetPlanByIdResponse
    {
        $plan = $this->planRepository->findById($command->planId);

        if ($plan === null) {
            throw new PlanNotFoundException($command->planId);
        }

        if (! $command->isAdmin && ! $plan->isActive()) {
            throw new PlanNotFoundException($command->planId);
        }

        return new GetPlanByIdResponse(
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
        );
    }
}
