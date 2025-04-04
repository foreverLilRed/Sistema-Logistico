<?php

namespace App\Providers;

use App\Repositories\ApiUserRepository;
use App\Repositories\LocalUserRepository;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositorioUsuariosServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, function () {
            return config('app.user_source') === 'api' 
                ? new ApiUserRepository() 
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
