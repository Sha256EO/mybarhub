<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\DTOs;

use App\TenantManagement\Plan\Domain\ValueObject\PlanLimits;

readonly class PlanLimitsData
{
    public function __construct(
        public int $maxBranches,
        public int $maxEmployees,
        public int $maxMenuItems,
        public int $maxTablesPerBranch,
        public int $maxMonthlyOrders,
        public int $storageGb,
    ) {}

    public static function fromValueObject(PlanLimits $limits): self
    {
        return new self(
            maxBranches: $limits->maxBranches,
            maxEmployees: $limits->maxEmployees,
            maxMenuItems: $limits->maxMenuItems,
            maxTablesPerBranch: $limits->maxTablesPerBranch,
            maxMonthlyOrders: $limits->maxMonthlyOrders,
            storageGb: $limits->storageGb,
        );
    }

    /** @return array<string, int> */
    public function toArray(): array
    {
        return [
            'maxBranches' => $this->maxBranches,
            'maxEmployees' => $this->maxEmployees,
            'maxMenuItems' => $this->maxMenuItems,
            'maxTablesPerBranch' => $this->maxTablesPerBranch,
            'maxMonthlyOrders' => $this->maxMonthlyOrders,
            'storageGb' => $this->storageGb,
        ];
    }
}
