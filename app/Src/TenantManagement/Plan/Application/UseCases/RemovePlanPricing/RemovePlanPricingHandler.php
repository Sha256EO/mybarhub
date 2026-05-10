<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\RemovePlanPricing;

use App\TenantManagement\Plan\Application\Exceptions\PlanNotFoundException;
use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;

class RemovePlanPricingHandler
{
    public function __construct(
        private PlanRepositoryInterface $planRepository,
    ) {}

    public function handle(RemovePlanPricingCommand $command): RemovePlanPricingResponse
    {
        $plan = $this->planRepository->findById($command->planId);

        if ($plan === null) {
            throw new PlanNotFoundException($command->planId);
        }

        $plan->removePricing($command->pricingId);

        $this->planRepository->save($plan);

        return new RemovePlanPricingResponse(
            planId: $plan->id(),
            pricingId: $command->pricingId,
            removed: true,
        );
    }
}
