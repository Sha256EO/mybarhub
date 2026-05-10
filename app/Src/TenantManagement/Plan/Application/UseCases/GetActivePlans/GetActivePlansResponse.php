<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\GetActivePlans;

use DateTimeImmutable;

readonly class GetActivePlansResponse
{
    /**
     * @param  string[]  $features
     * @param  array<int, array<string, string|int|float|bool>>  $pricing
     * @param  array<string, int>  $limits
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
        public string $description,
        public string $status,
        public array $features,
        public array $pricing,
        public array $limits,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {}
}
