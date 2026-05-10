<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\AddPlanPricing;

readonly class AddPlanPricingCommand
{
    public function __construct(
        public string $planId,
        public string $billingCycle,
        public float $amount,
        public string $currency,
        public int $trialDays = 0,
    ) {}
}
