<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Http\Controllers;

use App\TenantManagement\Plan\Application\Exceptions\PlanAlreadyExistsException;
use App\TenantManagement\Plan\Application\Exceptions\PlanNotFoundException;
use App\TenantManagement\Plan\Application\UseCases\ActivatePlan\ActivatePlanCommand;
use App\TenantManagement\Plan\Application\UseCases\ActivatePlan\ActivatePlanHandler;
use App\TenantManagement\Plan\Application\UseCases\AddPlanPricing\AddPlanPricingCommand;
use App\TenantManagement\Plan\Application\UseCases\AddPlanPricing\AddPlanPricingHandler;
use App\TenantManagement\Plan\Application\UseCases\ArchivePlan\ArchivePlanCommand;
use App\TenantManagement\Plan\Application\UseCases\ArchivePlan\ArchivePlanHandler;
use App\TenantManagement\Plan\Application\UseCases\CreatePlan\CreatePlanCommand;
use App\TenantManagement\Plan\Application\UseCases\CreatePlan\CreatePlanHandler;
use App\TenantManagement\Plan\Application\UseCases\DeprecatePlan\DeprecatePlanCommand;
use App\TenantManagement\Plan\Application\UseCases\DeprecatePlan\DeprecatePlanHandler;
use App\TenantManagement\Plan\Application\UseCases\GetActivePlans\GetActivePlansCommand;
use App\TenantManagement\Plan\Application\UseCases\GetActivePlans\GetActivePlansHandler;
use App\TenantManagement\Plan\Application\UseCases\GetPlanById\GetPlanByIdCommand;
use App\TenantManagement\Plan\Application\UseCases\GetPlanById\GetPlanByIdHandler;
use App\TenantManagement\Plan\Application\UseCases\RemovePlanPricing\RemovePlanPricingCommand;
use App\TenantManagement\Plan\Application\UseCases\RemovePlanPricing\RemovePlanPricingHandler;
use App\TenantManagement\Plan\Application\UseCases\UpdatePlan\UpdatePlanCommand;
use App\TenantManagement\Plan\Application\UseCases\UpdatePlan\UpdatePlanHandler;
use App\TenantManagement\Plan\Infrastructure\Http\Requests\AddPlanPricingRequest;
use App\TenantManagement\Plan\Infrastructure\Http\Requests\CreatePlanRequest;
use App\TenantManagement\Plan\Infrastructure\Http\Requests\RemovePlanPricingRequest;
use App\TenantManagement\Plan\Infrastructure\Http\Requests\UpdatePlanRequest;
use App\TenantManagement\Plan\Infrastructure\Http\Resources\PlanPricingResource;
use App\TenantManagement\Plan\Infrastructure\Http\Resources\PlanResource;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlanController
{
    public function __construct(
        private GetActivePlansHandler $getActivePlansHandler,
        private GetPlanByIdHandler $getPlanByIdHandler,
        private CreatePlanHandler $createPlanHandler,
        private UpdatePlanHandler $updatePlanHandler,
        private ActivatePlanHandler $activatePlanHandler,
        private DeprecatePlanHandler $deprecatePlanHandler,
        private ArchivePlanHandler $archivePlanHandler,
        private AddPlanPricingHandler $addPlanPricingHandler,
        private RemovePlanPricingHandler $removePlanPricingHandler,
    ) {}

    public function index(): JsonResponse
    {
        $response = $this->getActivePlansHandler->handle(new GetActivePlansCommand);

        return response()->json(PlanResource::collection($response), 200);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        try {
            $response = $this->getPlanByIdHandler->handle(new GetPlanByIdCommand(
                planId: $id,
                isAdmin: $request->user()?->hasRole('super_admin') ?? false,
            ));

            return response()->json(new PlanResource($response), 200);
        } catch (PlanNotFoundException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_NOT_FOUND', 404);
        }
    }

    public function store(CreatePlanRequest $request): JsonResponse
    {
        try {
            $payload = $request->validated();
            $created = $this->createPlanHandler->handle(new CreatePlanCommand(
                name: $payload['name'],
                slug: $payload['slug'] ?? '',
                description: $payload['description'],
                maxBranches: $payload['limit_max_branches'],
                maxEmployees: $payload['limit_max_employees'],
                maxMenuItems: $payload['limit_max_menu_items'],
                maxTablesPerBranch: $payload['limit_max_tables_per_branch'],
                maxMonthlyOrders: $payload['limit_max_monthly_orders'],
                storageGb: $payload['limit_storage_gb'],
                features: $payload['features'] ?? [],
            ));

            $response = $this->getPlanByIdHandler->handle(new GetPlanByIdCommand($created->id, true));

            return response()->json(new PlanResource($response), 201);
        } catch (PlanAlreadyExistsException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_ALREADY_EXISTS', 409);
        } catch (DomainException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_DOMAIN_ERROR', 422);
        }
    }

    public function update(UpdatePlanRequest $request, string $id): JsonResponse
    {
        try {
            $payload = $request->validated();
            $this->updatePlanHandler->handle(new UpdatePlanCommand(
                planId: $id,
                name: $payload['name'] ?? null,
                description: $payload['description'] ?? null,
                maxBranches: $payload['limit_max_branches'] ?? null,
                maxEmployees: $payload['limit_max_employees'] ?? null,
                maxMenuItems: $payload['limit_max_menu_items'] ?? null,
                maxTablesPerBranch: $payload['limit_max_tables_per_branch'] ?? null,
                maxMonthlyOrders: $payload['limit_max_monthly_orders'] ?? null,
                storageGb: $payload['limit_storage_gb'] ?? null,
                features: $payload['features'] ?? null,
            ));

            $response = $this->getPlanByIdHandler->handle(new GetPlanByIdCommand($id, true));

            return response()->json(new PlanResource($response), 200);
        } catch (PlanNotFoundException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_NOT_FOUND', 404);
        } catch (DomainException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_DOMAIN_ERROR', 422);
        }
    }

    public function activate(string $id): JsonResponse
    {
        try {
            $response = $this->activatePlanHandler->handle(new ActivatePlanCommand($id));

            return response()->json([
                'message' => 'Plan activado correctamente',
                'status' => $response->status,
            ], 200);
        } catch (PlanNotFoundException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_NOT_FOUND', 404);
        } catch (DomainException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_DOMAIN_ERROR', 422);
        }
    }

    public function deprecate(string $id): JsonResponse
    {
        try {
            $response = $this->deprecatePlanHandler->handle(new DeprecatePlanCommand($id));

            return response()->json([
                'message' => 'Plan deprecado correctamente',
                'status' => $response->status,
            ], 200);
        } catch (PlanNotFoundException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_NOT_FOUND', 404);
        } catch (DomainException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_DOMAIN_ERROR', 422);
        }
    }

    public function archive(string $id): JsonResponse
    {
        try {
            $response = $this->archivePlanHandler->handle(new ArchivePlanCommand($id));

            return response()->json([
                'message' => 'Plan archivado correctamente',
                'status' => $response->status,
            ], 200);
        } catch (PlanNotFoundException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_NOT_FOUND', 404);
        } catch (DomainException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_DOMAIN_ERROR', 422);
        }
    }

    public function addPricing(AddPlanPricingRequest $request, string $id): JsonResponse
    {
        try {
            $payload = $request->validated();
            $response = $this->addPlanPricingHandler->handle(new AddPlanPricingCommand(
                planId: $id,
                billingCycle: $payload['billing_cycle'],
                amount: (float) $payload['amount'],
                currency: $payload['currency'],
                trialDays: $payload['trial_days'] ?? 0,
            ));

            return response()->json(new PlanPricingResource([
                'id' => $response->pricingId,
                'billingCycle' => $response->billingCycle,
                'amount' => $response->amount,
                'currency' => $response->currency,
                'trialDays' => $response->trialDays,
                'hasTrial' => $response->trialDays > 0,
            ]), 201);
        } catch (PlanNotFoundException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_NOT_FOUND', 404);
        } catch (DomainException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_DOMAIN_ERROR', 422);
        }
    }

    public function removePricing(RemovePlanPricingRequest $request, string $id, string $pricingId): JsonResponse
    {
        try {
            $response = $this->removePlanPricingHandler->handle(new RemovePlanPricingCommand(
                planId: $id,
                pricingId: $pricingId,
            ));

            return response()->json([
                'message' => 'Precio eliminado correctamente',
                'plan_id' => $response->planId,
                'pricing_id' => $response->pricingId,
                'removed' => $response->removed,
            ], 200);
        } catch (PlanNotFoundException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_NOT_FOUND', 404);
        } catch (DomainException $exception) {
            return $this->jsonError($exception->getMessage(), 'PLAN_DOMAIN_ERROR', 422);
        }
    }

    private function jsonError(string $message, string $code, int $status): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'code' => $code,
        ], $status);
    }
}
