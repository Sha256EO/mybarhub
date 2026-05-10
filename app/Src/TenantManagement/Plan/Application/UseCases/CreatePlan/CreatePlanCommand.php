<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\CreatePlan;

readonly class CreatePlanCommand
{
    /** @param string[] $features */
    public function __construct(
        public string $name,
        public string $slug,
        public string $description,
        public int $maxBranches,
        public int $maxEmployees,
        public int $maxMenuItems,
        public int $maxTablesPerBranch,
        public int $maxMonthlyOrders,
        public int $storageGb,
        public array $features,
    ) {}
}
