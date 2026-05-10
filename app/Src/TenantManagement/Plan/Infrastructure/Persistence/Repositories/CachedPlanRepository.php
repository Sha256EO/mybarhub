<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Persistence\Repositories;

use App\TenantManagement\Plan\Domain\Contracts\PlanRepositoryInterface;
use App\TenantManagement\Plan\Domain\Entity\Plan;
use App\TenantManagement\Plan\Domain\Enum\PlanStatus;
use Illuminate\Cache\TaggableStore;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

class CachedPlanRepository implements PlanRepositoryInterface
{
    private const TTL_SECONDS = 3600;

    public function __construct(
        private EloquentPlanRepository $repository,
        private CacheRepository $cache,
    ) {}

    public function findById(string $id): ?Plan
    {
        return $this->plansCache()->remember(
            "plans:id:{$id}",
            self::TTL_SECONDS,
            fn (): ?Plan => $this->repository->findById($id),
        );
    }

    public function findBySlug(string $slug): ?Plan
    {
        return $this->plansCache()->remember(
            "plans:slug:{$slug}",
            self::TTL_SECONDS,
            fn (): ?Plan => $this->repository->findBySlug($slug),
        );
    }

    public function findByStatus(PlanStatus $status): array
    {
        return $this->repository->findByStatus($status);
    }

    public function findAllActive(): array
    {
        return $this->plansCache()->remember(
            'plans:active',
            self::TTL_SECONDS,
            fn (): array => $this->repository->findAllActive(),
        );
    }

    public function existsBySlug(string $slug, ?string $excludeId = null): bool
    {
        return $this->repository->existsBySlug($slug, $excludeId);
    }

    public function save(Plan $plan): void
    {
        $this->repository->save($plan);
        $this->flushPlansCache($plan);
    }

    public function delete(string $id): void
    {
        $plan = $this->repository->findById($id);
        $this->repository->delete($id);
        $this->flushPlansCache($plan);
    }

    private function flushPlansCache(?Plan $plan): void
    {
        if ($this->supportsTags()) {
            $this->cache->tags(['plans'])->flush();

            return;
        }

        $this->cache->forget('plans:active');

        if ($plan !== null) {
            $this->cache->forget('plans:id:'.$plan->id());
            $this->cache->forget('plans:slug:'.$plan->slug());
        }
    }

    private function plansCache(): CacheRepository
    {
        if ($this->supportsTags()) {
            return $this->cache->tags(['plans']);
        }

        return $this->cache;
    }

    private function supportsTags(): bool
    {
        return $this->cache->getStore() instanceof TaggableStore;
    }
}
