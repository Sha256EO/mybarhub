<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\DeprecatePlan;

readonly class DeprecatePlanCommand
{
    public function __construct(
        public string $planId,
    ) {}
}
