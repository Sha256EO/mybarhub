<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\ArchivePlan;

use DateTimeImmutable;

readonly class ArchivePlanResponse
{
    public function __construct(
        public string $id,
        public string $status,
        public DateTimeImmutable $updatedAt,
    ) {}
}
