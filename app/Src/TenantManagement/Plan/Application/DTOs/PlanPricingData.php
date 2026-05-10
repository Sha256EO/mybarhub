<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\DTOs;

use App\TenantManagement\Plan\Domain\Entity\PlanPricing;

readonly class PlanPricingData
{
    public function __construct(
        public string $id,
        public string $billingCycle,
        public float $amount,
        public string $currency,
        public int $trialDays,
        public bool $hasTrial,
    ) {}

    public static function fromEntity(PlanPricing $pricing): self
    {
        return new self(
            id: $pricing->id(),
            billingCycle: $pricing->billingCycle()->value,
            amount: round($pricing->amountInCents() / 100, 2),
            currency: $pricing->currency(),
            trialDays: $pricing->trialDays(),
            hasTrial: $pricing->hasTrial(),
        );
    }

    /** @return array<string, string|int|float|bool> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'billingCycle' => $this->billingCycle,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'trialDays' => $this->trialDays,
            'hasTrial' => $this->hasTrial,
        ];
    }
}
