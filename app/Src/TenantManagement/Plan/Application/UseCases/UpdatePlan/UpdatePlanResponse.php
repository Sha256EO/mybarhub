<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\UpdatePlan;

readonly class UpdatePlanResponse
{
    /** @param string[] $features */
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
        public string $description,
        public string $status,
        public array $features,
    ) {}
}
