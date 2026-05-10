<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Entity;

use App\TenantManagement\Plan\Domain\Enum\BillingCycle;
use App\TenantManagement\Plan\Domain\Enum\PlanFeature;
use App\TenantManagement\Plan\Domain\Enum\PlanStatus;
use App\TenantManagement\Plan\Domain\Events\PlanActivated;
use App\TenantManagement\Plan\Domain\Events\PlanArchived;
use App\TenantManagement\Plan\Domain\Events\PlanCreated;
use App\TenantManagement\Plan\Domain\Events\PlanDeprecated;
use App\TenantManagement\Plan\Domain\ValueObject\PlanLimits;
use DateTimeImmutable;
use DomainException;
use Ramsey\Uuid\Uuid;

class Plan
{
    private readonly string $id;

    private readonly DateTimeImmutable $createdAt;

    private DateTimeImmutable $updatedAt;

    /** @var PlanFeature[] */
    private array $features;

    /** @var PlanPricing[] */
    private array $pricing;

    /** @var object[] */
    private array $domainEvents = [];

    public function __construct(
        private string $name,
        private string $slug,
        private string $description,
        private PlanLimits $limits,
        private PlanStatus $status = PlanStatus::Draft,
        array $features = [],
        array $pricing = [],
        ?string $id = null,
        ?DateTimeImmutable $createdAt = null,
        ?DateTimeImmutable $updatedAt = null,
    ) {
        $this->id = $id ?? Uuid::uuid4()->toString();
        $this->createdAt = $createdAt ?? new DateTimeImmutable;
        $this->updatedAt = $updatedAt ?? new DateTimeImmutable;
        $this->features = $features;
        $this->pricing = $pricing;
    }

    // -------------------------------------------------------------------------
    // Factory — única forma de crear un Plan nuevo desde la aplicación
    // -------------------------------------------------------------------------
    public static function create(
        string $name,
        string $slug,
        string $description,
        PlanLimits $limits,
        array $features = [],
    ): self {
        $plan = new self(
            name: $name,
            slug: $slug,
            description: $description,
            limits: $limits,
            features: $features,
        );

        $plan->record(new PlanCreated($plan->id, $name));

        return $plan;
    }

    // -------------------------------------------------------------------------
    // Transiciones de estado
    // -------------------------------------------------------------------------
    public function activate(): void
    {
        $this->guardTransition(PlanStatus::Active);

        if (empty($this->pricing)) {
            throw new DomainException(
                'El plan debe tener al menos un precio antes de activarse.'
            );
        }

        $this->validateFeatureConsistency();

        $this->status = PlanStatus::Active;
        $this->updatedAt = new DateTimeImmutable;
        $this->record(new PlanActivated($this->id));
    }

    public function deprecate(): void
    {
        $this->guardTransition(PlanStatus::Deprecated);

        $this->status = PlanStatus::Deprecated;
        $this->updatedAt = new DateTimeImmutable;
        $this->record(new PlanDeprecated($this->id));
    }

    public function archive(): void
    {
        $this->guardTransition(PlanStatus::Archived);

        $this->status = PlanStatus::Archived;
        $this->updatedAt = new DateTimeImmutable;
        $this->record(new PlanArchived($this->id));
    }

    // -------------------------------------------------------------------------
    // Pricing
    // -------------------------------------------------------------------------
    public function addPricing(PlanPricing $newPricing): void
    {
        $this->guardEditable();

        foreach ($this->pricing as $existing) {
            if ($existing->conflictsWith($newPricing)) {
                throw new DomainException(
                    "Ya existe un precio para el ciclo '{$newPricing->billingCycle()->value}' en {$newPricing->currency()}."
                );
            }
        }

        $this->pricing[] = $newPricing;
        $this->updatedAt = new DateTimeImmutable;
    }

    public function removePricing(string $pricingId): void
    {
        $this->guardEditable();

        $filtered = array_filter(
            $this->pricing,
            fn (PlanPricing $p) => $p->id() !== $pricingId
        );

        if (count($filtered) === count($this->pricing)) {
            throw new DomainException("No se encontró el precio con id '{$pricingId}'.");
        }

        $this->pricing = array_values($filtered);
        $this->updatedAt = new DateTimeImmutable;
    }

    public function getPricingFor(BillingCycle $cycle, string $currency): ?PlanPricing
    {
        foreach ($this->pricing as $pricing) {
            if ($pricing->billingCycle() === $cycle && $pricing->currency() === $currency) {
                return $pricing;
            }
        }

        return null;
    }

    // -------------------------------------------------------------------------
    // Features
    // -------------------------------------------------------------------------
    public function addFeature(PlanFeature $feature): void
    {
        $this->guardEditable();

        if (! $this->hasFeature($feature)) {
            $this->features[] = $feature;
            $this->updatedAt = new DateTimeImmutable;
        }
    }

    public function removeFeature(PlanFeature $feature): void
    {
        $this->guardEditable();

        $this->features = array_values(array_filter(
            $this->features,
            fn (PlanFeature $f) => $f !== $feature
        ));
        $this->updatedAt = new DateTimeImmutable;
    }

    public function hasFeature(PlanFeature $feature): bool
    {
        return in_array($feature, $this->features, strict: true);
    }

    // -------------------------------------------------------------------------
    // Guards privados — reglas reutilizables
    // -------------------------------------------------------------------------
    private function guardTransition(PlanStatus $target): void
    {
        if (! $this->status->canTransitionTo($target)) {
            throw new DomainException(
                "Transición inválida: '{$this->status->value}' → '{$target->value}'."
            );
        }
    }

    private function guardEditable(): void
    {
        if (! $this->status->isEditable()) {
            throw new DomainException(
                "No se puede modificar un plan en estado '{$this->status->value}'."
            );
        }
    }

    /**
     * Valida consistencia entre features y límites antes de activar.
     * Ej: no tiene sentido activar MultiBranch si maxBranches === 1.
     */
    private function validateFeatureConsistency(): void
    {
        if (
            $this->hasFeature(PlanFeature::MultiBranch) &&
            $this->limits->maxBranches === 1
        ) {
            throw new DomainException(
                'Inconsistencia: el plan tiene MultiBranch habilitado pero maxBranches es 1.'
            );
        }

        if (
            $this->hasFeature(PlanFeature::AnalyticsAdvanced) &&
            ! $this->hasFeature(PlanFeature::AnalyticsBasic)
        ) {
            throw new DomainException(
                'Inconsistencia: AnalyticsAdvanced requiere que AnalyticsBasic también esté habilitado.'
            );
        }
    }

    // -------------------------------------------------------------------------
    // Domain Events
    // -------------------------------------------------------------------------
    private function record(object $event): void
    {
        $this->domainEvents[] = $event;
    }

    public function pullDomainEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];

        return $events;
    }

    // -------------------------------------------------------------------------
    // Getters
    // -------------------------------------------------------------------------
    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function slug(): string
    {
        return $this->slug;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function status(): PlanStatus
    {
        return $this->status;
    }

    public function limits(): PlanLimits
    {
        return $this->limits;
    }

    public function features(): array
    {
        return $this->features;
    }

    public function pricing(): array
    {
        return $this->pricing;
    }

    public function isActive(): bool
    {
        return $this->status === PlanStatus::Active;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
