<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Http\Resources;

use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $limits = is_array($this->resource) ? ($this->resource['limits'] ?? []) : (array) ($this->limits ?? []);
        $pricing = is_array($this->resource) ? ($this->resource['pricing'] ?? []) : (array) ($this->pricing ?? []);

        return [
            'id' => is_array($this->resource) ? $this->resource['id'] : $this->id,
            'name' => is_array($this->resource) ? $this->resource['name'] : $this->name,
            'slug' => is_array($this->resource) ? $this->resource['slug'] : $this->slug,
            'description' => is_array($this->resource) ? ($this->resource['description'] ?? '') : ($this->description ?? ''),
            'status' => is_array($this->resource) ? $this->resource['status'] : $this->status,
            'features' => is_array($this->resource) ? ($this->resource['features'] ?? []) : ($this->features ?? []),
            'limits' => [
                'max_branches' => $limits['maxBranches'] ?? null,
                'max_employees' => $limits['maxEmployees'] ?? null,
                'max_menu_items' => $limits['maxMenuItems'] ?? null,
                'max_tables_per_branch' => $limits['maxTablesPerBranch'] ?? null,
                'max_monthly_orders' => $limits['maxMonthlyOrders'] ?? null,
                'storage_gb' => $limits['storageGb'] ?? null,
            ],
            'pricing' => PlanPricingResource::collection($pricing),
            'created_at' => $this->dateToIso(is_array($this->resource) ? ($this->resource['createdAt'] ?? null) : ($this->createdAt ?? null)),
            'updated_at' => $this->dateToIso(is_array($this->resource) ? ($this->resource['updatedAt'] ?? null) : ($this->updatedAt ?? null)),
        ];
    }

    private function dateToIso(mixed $value): ?string
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format(DateTimeInterface::ATOM);
        }

        return null;
    }
}
