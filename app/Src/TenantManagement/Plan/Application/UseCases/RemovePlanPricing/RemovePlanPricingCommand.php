<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\RemovePlanPricing;

readonly class RemovePlanPricingCommand
{
    public function __construct(
        public string $planId,
        public string $pricingId,
    ) {}
}
