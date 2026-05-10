<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Enum;

enum PlanStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Deprecated = 'deprecated';
    case Archived = 'archived';

    /**
     * Define las transiciones válidas entre estados.
     */
    public function canTransitionTo(self $newStatus): bool
    {
        return match ($this) {
            self::Draft => $newStatus === self::Active,
            self::Active => $newStatus === self::Deprecated,
            self::Deprecated => $newStatus === self::Archived,
            self::Archived => false,
        };
    }

    public function isEditable(): bool
    {
        return match ($this) {
            self::Draft => true,
            self::Active,
            self::Deprecated,
            self::Archived => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Borrador',
            self::Active => 'Activo',
            self::Deprecated => 'Deprecado',
            self::Archived => 'Archivado',
        };
    }
}
