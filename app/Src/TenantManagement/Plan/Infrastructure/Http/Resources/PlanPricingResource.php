<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanPricingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $amount = is_array($this->resource)
            ? (float) ($this->resource['amount'] ?? 0)
            : (float) ($this->amount ?? 0);

        return [
            'id' => is_array($this->resource) ? $this->resource['id'] : $this->id,
            'billing_cycle' => is_array($this->resource) ? $this->resource['billingCycle'] : $this->billingCycle,
            'amount' => number_format($amount, 2, '.', ''),
            'currency' => is_array($this->resource) ? $this->resource['currency'] : $this->currency,
            'trial_days' => is_array($this->resource) ? $this->resource['trialDays'] : $this->trialDays,
            'has_trial' => is_array($this->resource) ? $this->resource['hasTrial'] : $this->hasTrial,
        ];
    }
}
