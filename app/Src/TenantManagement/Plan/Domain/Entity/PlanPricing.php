<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Entity;

use App\TenantManagement\Plan\Domain\Enum\BillingCycle;
use DateTimeImmutable;
use InvalidArgumentException;
use Ramsey\Uuid\Uuid;

/**
 * Entidad hija de Plan.
 * Tiene identidad propia porque es referenciada por Subscription.
 * Solo se modifica a través del Aggregate Root (Plan).
 */
class PlanPricing
{
    private readonly string $id;

    private readonly DateTimeImmutable $createdAt;

    private DateTimeImmutable $updatedAt;

    // Monedas soportadas — centralizado aquí para no duplicar en toda la app
    private const SUPPORTED_CURRENCIES = ['ARS', 'USD', 'MXN', 'CLP', 'COP', 'UYU'];

    public function __construct(
        private readonly string $planId,
        private readonly BillingCycle $billingCycle,
        private int $amountInCents,
        private readonly string $currency,
        private int $trialDays,
        ?string $id = null,
        ?DateTimeImmutable $createdAt = null,
        ?DateTimeImmutable $updatedAt = null,
    ) {
        $this->id = $id ?? Uuid::uuid4()->toString();
        $this->createdAt = $createdAt ?? new DateTimeImmutable;
        $this->updatedAt = $updatedAt ?? new DateTimeImmutable;

        $this->validate();
    }

    public function updateAmountInCents(int $newAmountInCents): void
    {
        if ($newAmountInCents <= 0) {
            throw new InvalidArgumentException(
                "El precio debe ser mayor a 0 centavos. Valor recibido: {$newAmountInCents}"
            );
        }

        $this->amountInCents = $newAmountInCents;
        $this->updatedAt = new DateTimeImmutable;
    }

    public function updateTrialDays(int $days): void
    {
        if ($days < 0) {
            throw new InvalidArgumentException(
                "Los días de trial no pueden ser negativos. Valor recibido: {$days}"
            );
        }

        $this->trialDays = $days;
        $this->updatedAt = new DateTimeImmutable;
    }

    public function hasTrial(): bool
    {
        return $this->trialDays > 0;
    }

    /**
     * Dos PlanPricing con mismo ciclo y moneda se consideran duplicados.
     * Útil para la validación en Plan::addPricing().
     */
    public function conflictsWith(self $other): bool
    {
        return $this->billingCycle === $other->billingCycle
            && $this->currency === $other->currency;
    }

    // Getters
    public function id(): string
    {
        return $this->id;
    }

    public function planId(): string
    {
        return $this->planId;
    }

    public function billingCycle(): BillingCycle
    {
        return $this->billingCycle;
    }

    public function amountInCents(): int
    {
        return $this->amountInCents;
    }

    public function currency(): string
    {
        return $this->currency;
    }

    public function trialDays(): int
    {
        return $this->trialDays;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    private function validate(): void
    {
        if ($this->amountInCents <= 0) {
            throw new InvalidArgumentException(
                "El precio debe ser mayor a 0 centavos. Valor recibido: {$this->amountInCents}"
            );
        }

        if ($this->trialDays < 0) {
            throw new InvalidArgumentException(
                'Los días de trial no pueden ser negativos.'
            );
        }

        if (! in_array($this->currency, self::SUPPORTED_CURRENCIES, strict: true)) {
            throw new InvalidArgumentException(
                "Moneda no soportada: '{$this->currency}'. Soportadas: ".implode(', ', self::SUPPORTED_CURRENCIES)
            );
        }
    }
}
