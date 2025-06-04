<?php

namespace App\Providers;

use App\Repositories\ApiUserRepository;
use App\Repositories\LocalUserRepository;
use App\Repositories\UserRepositoryInterface;
use App\Services\GthService;
use Illuminate\Support\ServiceProvider;

class RepositorioUsuariosServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, function ($app) {
            return config('app.user_source') === 'api'
                ? new ApiUserRepository(($app->make(GthService::class)) )
                : new LocalUserRepository();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
