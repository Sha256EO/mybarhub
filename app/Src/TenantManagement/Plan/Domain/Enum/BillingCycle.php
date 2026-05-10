<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Enum;

enum BillingCycle: string
{
    case Monthly = 'monthly';
    case Annually = 'annually';

    /**
     * Cuántos meses representa cada ciclo.
     */
    public function monthsCount(): int
    {
        return match ($this) {
            self::Monthly => 1,
            self::Annually => 12,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Monthly => 'Mensual',
            self::Annually => 'Anual',
        };
    }

    /** @return string[] */
    public static function values(): array
    {
        return array_map(
            static fn (self $cycle): string => $cycle->value,
            self::cases(),
        );
    }
}
