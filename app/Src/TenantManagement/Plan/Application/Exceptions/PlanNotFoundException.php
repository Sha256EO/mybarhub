<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\Exceptions;

use RuntimeException;

class PlanNotFoundException extends RuntimeException
{
    public function __construct(string $planId)
    {
        parent::__construct("Plan no encontrado: '{$planId}'.", 404);
    }
}
