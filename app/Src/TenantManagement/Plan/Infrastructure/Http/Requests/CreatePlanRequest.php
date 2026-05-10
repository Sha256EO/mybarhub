<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Http\Requests;

use App\TenantManagement\Plan\Domain\Enum\PlanFeature;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100', 'alpha_dash'],
            'description' => ['required', 'string', 'max:1000'],
            'limit_max_branches' => ['required', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_employees' => ['required', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_menu_items' => ['required', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_tables_per_branch' => ['required', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_monthly_orders' => ['required', 'integer', 'min:-1', 'not_in:0'],
            'limit_storage_gb' => ['required', 'integer', 'min:-1', 'not_in:0'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', Rule::in(PlanFeature::values())],
        ];
    }
}
