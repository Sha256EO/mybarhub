<?php

declare(strict_types=1);

namespace Tests\Feature\TenantManagement\Plan;

use App\TenantManagement\Plan\Application\UseCases\ActivatePlan\ActivatePlanCommand;
use App\TenantManagement\Plan\Application\UseCases\ActivatePlan\ActivatePlanHandler;
use App\TenantManagement\Plan\Application\UseCases\AddPlanPricing\AddPlanPricingCommand;
use App\TenantManagement\Plan\Application\UseCases\AddPlanPricing\AddPlanPricingHandler;
use App\TenantManagement\Plan\Application\UseCases\CreatePlan\CreatePlanCommand;
use App\TenantManagement\Plan\Application\UseCases\CreatePlan\CreatePlanHandler;
use App\TenantManagement\Plan\Application\UseCases\GetActivePlans\GetActivePlansCommand;
use App\TenantManagement\Plan\Application\UseCases\GetActivePlans\GetActivePlansHandler;
use App\TenantManagement\Plan\Application\UseCases\GetPlanById\GetPlanByIdCommand;
use App\TenantManagement\Plan\Application\UseCases\GetPlanById\GetPlanByIdHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanModuleSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', [
            '--path' => 'app/Src/TenantManagement/Plan/Infrastructure/Migrations',
            '--realpath' => true,
        ])->run();
    }

    public function test_plan_lifecycle_smoke(): void
    {
        $createHandler = app(CreatePlanHandler::class);
        $addPricingHandler = app(AddPlanPricingHandler::class);
        $activateHandler = app(ActivatePlanHandler::class);
        $getByIdHandler = app(GetPlanByIdHandler::class);
        $getActiveHandler = app(GetActivePlansHandler::class);

        $created = $createHandler->handle(new CreatePlanCommand(
            name: 'Plan Pro',
            slug: '',
            description: 'Plan para bares con operaciones avanzadas',
            maxBranches: 3,
            maxEmployees: 20,
            maxMenuItems: 300,
            maxTablesPerBranch: 40,
            maxMonthlyOrders: 5000,
            storageGb: 10,
            features: ['digital_menu', 'analytics_basic'],
        ));

        $this->assertNotEmpty($created->id);
        $this->assertSame('plan-pro', $created->slug);
        $this->assertSame('draft', $created->status);

        $pricing = $addPricingHandler->handle(new AddPlanPricingCommand(
            planId: $created->id,
            billingCycle: 'monthly',
            amount: 99.99,
            currency: 'USD',
            trialDays: 14,
        ));

        $this->assertNotEmpty($pricing->pricingId);
        $this->assertSame(99.99, $pricing->amount);

        $activated = $activateHandler->handle(new ActivatePlanCommand($created->id));

        $this->assertSame($created->id, $activated->id);
        $this->assertSame('active', $activated->status);

        $planById = $getByIdHandler->handle(new GetPlanByIdCommand($created->id, false));

        $this->assertSame($created->id, $planById->id);
        $this->assertSame('active', $planById->status);
        $this->assertCount(1, $planById->pricing);

        $activePlans = $getActiveHandler->handle(new GetActivePlansCommand);

        $this->assertCount(1, $activePlans);
        $this->assertSame($created->id, $activePlans[0]->id);
    }
}
