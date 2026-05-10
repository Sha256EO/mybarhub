<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\UseCases\ArchivePlan;

use App\TenantManagement\Plan\Application\Exceptions\PlanNotFoundException;
use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use Illuminate\Contracts\Events\Dispatcher;

class ArchivePlanHandler
{
    public function __construct(
        private PlanRepositoryInterface $planRepository,
        private Dispatcher $eventDispatcher,
    ) {}

    public function handle(ArchivePlanCommand $command): ArchivePlanResponse
    {
        $plan = $this->planRepository->findById($command->planId);

        if ($plan === null) {
            throw new PlanNotFoundException($command->planId);
        }

        $plan->archive();

        $this->planRepository->save($plan);

        foreach ($plan->pullDomainEvents() as $event) {
            $this->eventDispatcher->dispatch($event);
        }

        return new ArchivePlanResponse(
            id: $plan->id(),
            status: $plan->status()->value,
            updatedAt: $plan->updatedAt(),
        );
    }
}
