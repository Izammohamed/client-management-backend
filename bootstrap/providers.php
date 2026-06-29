<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    Nwidart\Modules\LaravelModulesServiceProvider::class,
    Modules\ClientManagement\app\Providers\ClientManagementServiceProvider::class,
];
