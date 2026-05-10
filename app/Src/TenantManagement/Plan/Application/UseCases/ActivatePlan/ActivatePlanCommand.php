<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\ActivatePlan;

readonly class ActivatePlanCommand
{
    public function __construct(
        public string $planId,
    ) {}
}
