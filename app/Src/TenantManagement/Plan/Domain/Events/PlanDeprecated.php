<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Events;

use DateTimeImmutable;

final readonly class PlanDeprecated
{
    public DateTimeImmutable $occurredAt;

    public function __construct(
        public string $planId,
    ) {
        $this->occurredAt = new DateTimeImmutable;
    }
}
