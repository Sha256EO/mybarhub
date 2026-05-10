<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\UpdatePlan;

readonly class UpdatePlanCommand
{
    /** @param string[]|null $features */
    public function __construct(
        public string $planId,
        public ?string $name,
        public ?string $description,
        public ?int $maxBranches,
        public ?int $maxEmployees,
        public ?int $maxMenuItems,
        public ?int $maxTablesPerBranch,
        public ?int $maxMonthlyOrders,
        public ?int $storageGb,
        public ?array $features,
    ) {}
}
