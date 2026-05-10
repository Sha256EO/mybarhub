<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\DeprecatePlan;

use DateTimeImmutable;

readonly class DeprecatePlanResponse
{
    public function __construct(
        public string $id,
        public string $status,
        public DateTimeImmutable $updatedAt,
    ) {}
}
