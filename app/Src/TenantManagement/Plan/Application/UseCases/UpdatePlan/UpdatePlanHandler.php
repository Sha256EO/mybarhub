<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\UpdatePlan;

use App\TenantManagement\Plan\Application\Exceptions\PlanNotFoundException;
use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Domain\Entity\Plan;
use App\TenantManagement\Plan\Domain\Enum\PlanFeature;
use App\TenantManagement\Plan\Domain\ValueObject\PlanLimits;
use DomainException;

class UpdatePlanHandler
{
    public function __construct(
        private PlanRepositoryInterface $planRepository,
    ) {}

    public function handle(UpdatePlanCommand $command): UpdatePlanResponse
    {
        $plan = $this->planRepository->findById($command->planId);

        if ($plan === null) {
            throw new PlanNotFoundException($command->planId);
        }

        if (! $plan->status()->isEditable()) {
            throw new DomainException("No se puede modificar un plan en estado '{$plan->status()->value}'.");
        }

        $updatedLimits = new PlanLimits(
            maxBranches: $command->maxBranches ?? $plan->limits()->maxBranches,
            maxEmployees: $command->maxEmployees ?? $plan->limits()->maxEmployees,
            maxMenuItems: $command->maxMenuItems ?? $plan->limits()->maxMenuItems,
            maxTablesPerBranch: $command->maxTablesPerBranch ?? $plan->limits()->maxTablesPerBranch,
            maxMonthlyOrders: $command->maxMonthlyOrders ?? $plan->limits()->maxMonthlyOrders,
            storageGb: $command->storageGb ?? $plan->limits()->storageGb,
        );

        $updatedFeatures = $command->features === null
            ? $plan->features()
            : $this->mapFeatures($command->features);

        $updatedPlan = new Plan(
            name: $command->name ?? $plan->name(),
            slug: $plan->slug(),
            description: $command->description ?? $plan->description(),
            limits: $updatedLimits,
            status: $plan->status(),
            features: $updatedFeatures,
            pricing: $plan->pricing(),
            id: $plan->id(),
            createdAt: $plan->createdAt(),
            updatedAt: $plan->updatedAt(),
        );

        $this->planRepository->save($updatedPlan);

        return new UpdatePlanResponse(
            id: $updatedPlan->id(),
            name: $updatedPlan->name(),
            slug: $updatedPlan->slug(),
            description: $updatedPlan->description(),
            status: $updatedPlan->status()->value,
            features: array_map(
                static fn (PlanFeature $feature): string => $feature->value,
                $updatedPlan->features(),
            ),
        );
    }

    /** @param string[] $featureValues
     * @return PlanFeature[]
     */
    private function mapFeatures(array $featureValues): array
    {
        $features = [];

        foreach ($featureValues as $featureValue) {
            $feature = PlanFeature::tryFrom($featureValue);

            if ($feature === null) {
                throw new DomainException("Feature inválida: '{$featureValue}'.");
            }

            if (! in_array($feature, $features, true)) {
                $features[] = $feature;
            }
        }

        return $features;
    }
}
