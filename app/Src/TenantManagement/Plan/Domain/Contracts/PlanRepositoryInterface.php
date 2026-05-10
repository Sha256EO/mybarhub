<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Contracts;

use App\TenantManagement\Plan\Domain\Entity\Plan;
use App\TenantManagement\Plan\Domain\Enum\PlanStatus;

interface PlanRepositoryInterface
{
    public function findById(string $id): ?Plan;

    public function findBySlug(string $slug): ?Plan;

    /** @return Plan[] */
    public function findByStatus(PlanStatus $status): array;

    /** @return Plan[] Solo planes Active — el más usado, merece método propio */
    public function findAllActive(): array;

    /**
     * Verifica si el slug ya existe (para validar unicidad sin cargar el objeto completo).
     * Más eficiente que findBySlug() + null check en el use case.
     */
    public function existsBySlug(string $slug, ?string $excludeId = null): bool;

    public function save(Plan $plan): void;

    public function delete(string $id): void;
}
