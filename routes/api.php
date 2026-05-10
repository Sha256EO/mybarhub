<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::middleware('api')
    ->group(base_path('app/Src/TenantManagement/Plan/Infrastructure/Http/Routes/plan.routes.php'));
