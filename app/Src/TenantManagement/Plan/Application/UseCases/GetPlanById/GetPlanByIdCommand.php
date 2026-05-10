<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\GetPlanById;

readonly class GetPlanByIdCommand
{
    public function __construct(
        public string $planId,
        public bool $isAdmin,
    ) {}
}
