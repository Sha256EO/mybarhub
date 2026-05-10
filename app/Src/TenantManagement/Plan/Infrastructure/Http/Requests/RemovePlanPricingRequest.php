<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RemovePlanPricingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin') ?? false;
    }

    public function rules(): array
    {
        return [];
    }
}
