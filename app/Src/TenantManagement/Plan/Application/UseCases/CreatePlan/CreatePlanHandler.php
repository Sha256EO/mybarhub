<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\CreatePlan;

use App\TenantManagement\Plan\Application\Exceptions\PlanAlreadyExistsException;
use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Domain\Entity\Plan;
use App\TenantManagement\Plan\Domain\Enum\PlanFeature;
use App\TenantManagement\Plan\Domain\ValueObject\PlanLimits;
use DomainException;
use Illuminate\Contracts\Events\Dispatcher;

class CreatePlanHandler
{
    public function __construct(
        private PlanRepositoryInterface $planRepository,
        private Dispatcher $eventDispatcher,
    ) {}

    public function handle(CreatePlanCommand $command): CreatePlanResponse
    {
        $slug = $this->buildSlug($command->slug, $command->name);

        if ($this->planRepository->existsBySlug($slug)) {
            throw new PlanAlreadyExistsException($slug);
        }

        $limits = new PlanLimits(
            maxBranches: $command->maxBranches,
            maxEmployees: $command->maxEmployees,
            maxMenuItems: $command->maxMenuItems,
            maxTablesPerBranch: $command->maxTablesPerBranch,
            maxMonthlyOrders: $command->maxMonthlyOrders,
            storageGb: $command->storageGb,
        );

        $features = $this->mapFeatures($command->features);

        $plan = Plan::create(
            name: $command->name,
            slug: $slug,
            description: $command->description,
            limits: $limits,
            features: $features,
        );

        $this->planRepository->save($plan);

        foreach ($plan->pullDomainEvents() as $event) {
            $this->eventDispatcher->dispatch($event);
        }

        return new CreatePlanResponse(
            id: $plan->id(),
            name: $plan->name(),
            slug: $plan->slug(),
            status: $plan->status()->value,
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

            $features[] = $feature;
        }

        return $features;
    }

    private function buildSlug(string $slug, string $name): string
    {
        $baseValue = trim($slug) === '' ? $name : $slug;

        $normalized = mb_strtolower($baseValue);
        $normalized = preg_replace('/[^a-z0-9\s-]/', '', $normalized) ?? '';
        $normalized = preg_replace('/\s+/', '-', trim($normalized)) ?? '';
        $normalized = preg_replace('/-+/', '-', $normalized) ?? '';

        if ($normalized === '') {
            throw new DomainException('No se pudo generar un slug válido para el plan.');
        }

        return $normalized;
    }
}
