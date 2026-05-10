<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Events;

use DateTimeImmutable;

final readonly class PlanCreated
{
    public DateTimeImmutable $occurredAt;

    public function __construct(
        public string $planId,
        public string $planName,
    ) {
        $this->occurredAt = new DateTimeImmutable;
    }
}
