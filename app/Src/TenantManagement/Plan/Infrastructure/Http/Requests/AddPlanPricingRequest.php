<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Http\Requests;

use App\TenantManagement\Plan\Domain\Enum\BillingCycle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddPlanPricingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'billing_cycle' => ['required', 'string', Rule::in(BillingCycle::values())],
            'amount' => ['required', 'numeric', 'min:0.01', 'decimal:0,2'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['ARS', 'USD', 'MXN', 'CLP', 'COP', 'UYU'])],
            'trial_days' => ['nullable', 'integer', 'min:0', 'max:90'],
        ];
    }
}
