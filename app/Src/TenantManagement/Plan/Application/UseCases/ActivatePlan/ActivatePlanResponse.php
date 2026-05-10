<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\ActivatePlan;

use DateTimeImmutable;

readonly class ActivatePlanResponse
{
    public function __construct(
        public string $id,
        public string $status,
        public DateTimeImmutable $updatedAt,
    ) {}
}
