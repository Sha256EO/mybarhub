<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\AddPlanPricing;

use App\TenantManagement\Plan\Application\Exceptions\PlanNotFoundException;
use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Domain\Entity\PlanPricing;
use App\TenantManagement\Plan\Domain\Enum\BillingCycle;

class AddPlanPricingHandler
{
    public function __construct(
        private PlanRepositoryInterface $planRepository,
    ) {}

    public function handle(AddPlanPricingCommand $command): AddPlanPricingResponse
    {
        $plan = $this->planRepository->findById($command->planId);

        if ($plan === null) {
            throw new PlanNotFoundException($command->planId);
        }

        $pricing = new PlanPricing(
            planId: $plan->id(),
            billingCycle: BillingCycle::from($command->billingCycle),
            amountInCents: (int) round($command->amount * 100),
            currency: $command->currency,
            trialDays: $command->trialDays,
        );

        $plan->addPricing($pricing);

        $this->planRepository->save($plan);

        return new AddPlanPricingResponse(
            pricingId: $pricing->id(),
            planId: $plan->id(),
            billingCycle: $pricing->billingCycle()->value,
            amount: round($pricing->amountInCents() / 100, 2),
            currency: $pricing->currency(),
            trialDays: $pricing->trialDays(),
        );
    }
}
