<?php

namespace Modules\ClientManagement\app\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\ClientManagement\app\Repositories\ClientInterface;
use Modules\ClientManagement\app\Repositories\ClientImplementation;

class ClientManagementServiceProvider extends ServiceProvider
{
    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind ClientInterface to ClientImplementation
        $this->app->bind(ClientInterface::class, ClientImplementation::class);
    }
}
