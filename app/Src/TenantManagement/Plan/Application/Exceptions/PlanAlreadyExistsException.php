<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Application\Exceptions;

use RuntimeException;

class PlanAlreadyExistsException extends RuntimeException
{
    public function __construct(string $slug)
    {
        parent::__construct("Ya existe un plan con slug '{$slug}'.", 409);
    }
}
