<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Http\Requests;

use App\TenantManagement\Plan\Domain\Enum\PlanFeature;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:100'],
            'description' => ['sometimes', 'string', 'max:1000'],
            'limit_max_branches' => ['sometimes', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_employees' => ['sometimes', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_menu_items' => ['sometimes', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_tables_per_branch' => ['sometimes', 'integer', 'min:-1', 'not_in:0'],
            'limit_max_monthly_orders' => ['sometimes', 'integer', 'min:-1', 'not_in:0'],
            'limit_storage_gb' => ['sometimes', 'integer', 'min:-1', 'not_in:0'],
            'features' => ['sometimes', 'array'],
            'features.*' => ['string', Rule::in(PlanFeature::values())],
        ];
    }
}
