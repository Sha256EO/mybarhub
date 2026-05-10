<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class PlanModel extends Model
{
    use HasUuids;

    protected $table = 'plans';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'description',
        'status',
        'limit_max_branches',
        'limit_max_employees',
        'limit_max_menu_items',
        'limit_max_tables_per_branch',
        'limit_max_monthly_orders',
        'limit_storage_gb',
    ];

    protected $casts = [
        'limit_max_branches' => 'integer',
        'limit_max_employees' => 'integer',
        'limit_max_menu_items' => 'integer',
        'limit_max_tables_per_branch' => 'integer',
        'limit_max_monthly_orders' => 'integer',
        'limit_storage_gb' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pricing(): HasMany
    {
        return $this->hasMany(PlanPricingModel::class, 'plan_id');
    }

    public function features(): HasMany
    {
        return $this->hasMany(PlanFeatureModel::class, 'plan_id');
    }
}
