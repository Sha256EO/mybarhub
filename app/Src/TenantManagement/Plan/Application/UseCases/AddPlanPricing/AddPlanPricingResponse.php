<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\AddPlanPricing;

readonly class AddPlanPricingResponse
{
    public function __construct(
        public string $pricingId,
        public string $planId,
        public string $billingCycle,
        public float $amount,
        public string $currency,
        public int $trialDays,
    ) {}
}
