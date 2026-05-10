<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\ValueObject;

use InvalidArgumentException;

/**
 * Value Object — no tiene identidad propia.
 * Se compara por valor, es inmutable.
 * Se persiste como columnas dentro de la tabla `plans`, no en tabla propia.
 */
final class PlanLimits
{
    public const UNLIMITED = -1;

    public function __construct(
        public readonly int $maxBranches,
        public readonly int $maxEmployees,
        public readonly int $maxMenuItems,
        public readonly int $maxTablesPerBranch,
        public readonly int $maxMonthlyOrders,
        public readonly int $storageGb,
    ) {
        $this->validate();
    }

    public static function unlimited(): self
    {
        return new self(
            maxBranches: self::UNLIMITED,
            maxEmployees: self::UNLIMITED,
            maxMenuItems: self::UNLIMITED,
            maxTablesPerBranch: self::UNLIMITED,
            maxMonthlyOrders: self::UNLIMITED,
            storageGb: self::UNLIMITED,
        );
    }

    public function isFieldUnlimited(string $field): bool
    {
        return match ($field) {
            'maxBranches' => $this->maxBranches === self::UNLIMITED,
            'maxEmployees' => $this->maxEmployees === self::UNLIMITED,
            'maxMenuItems' => $this->maxMenuItems === self::UNLIMITED,
            'maxTablesPerBranch' => $this->maxTablesPerBranch === self::UNLIMITED,
            'maxMonthlyOrders' => $this->maxMonthlyOrders === self::UNLIMITED,
            'storageGb' => $this->storageGb === self::UNLIMITED,
            default => throw new InvalidArgumentException("Campo desconocido: {$field}"),
        };
    }

    /**
     * Verifica si un valor dado supera el límite de un campo.
     * Retorna false si el campo es ilimitado (siempre pasa).
     */
    public function exceeds(string $field, int $currentValue): bool
    {
        if ($this->isFieldUnlimited($field)) {
            return false;
        }

        return $currentValue >= match ($field) {
            'maxBranches' => $this->maxBranches,
            'maxEmployees' => $this->maxEmployees,
            'maxMenuItems' => $this->maxMenuItems,
            'maxTablesPerBranch' => $this->maxTablesPerBranch,
            'maxMonthlyOrders' => $this->maxMonthlyOrders,
            'storageGb' => $this->storageGb,
            default => throw new InvalidArgumentException("Campo desconocido: {$field}"),
        };
    }

    public function equals(self $other): bool
    {
        return $this->maxBranches === $other->maxBranches
            && $this->maxEmployees === $other->maxEmployees
            && $this->maxMenuItems === $other->maxMenuItems
            && $this->maxTablesPerBranch === $other->maxTablesPerBranch
            && $this->maxMonthlyOrders === $other->maxMonthlyOrders
            && $this->storageGb === $other->storageGb;
    }

    private function validate(): void
    {
        $fields = [
            'maxBranches' => $this->maxBranches,
            'maxEmployees' => $this->maxEmployees,
            'maxMenuItems' => $this->maxMenuItems,
            'maxTablesPerBranch' => $this->maxTablesPerBranch,
            'maxMonthlyOrders' => $this->maxMonthlyOrders,
            'storageGb' => $this->storageGb,
        ];

        foreach ($fields as $name => $value) {
            // Solo permite -1 (ilimitado) o entero positivo
            if ($value !== self::UNLIMITED && $value <= 0) {
                throw new InvalidArgumentException(
                    "PlanLimits: '{$name}' debe ser -1 (ilimitado) o mayor a 0. Valor recibido: {$value}"
                );
            }
        }
    }
}
