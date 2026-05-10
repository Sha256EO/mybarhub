<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\ArchivePlan;

readonly class ArchivePlanCommand
{
    public function __construct(
        public string $planId,
    ) {}
}
