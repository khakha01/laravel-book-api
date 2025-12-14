<?php

namespace App\Providers;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Guards\JwtUserGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Auth::extend('api-user', function ($app, $name, array $config){
            $useRepository = app(IUserRepository::class);
            $request = $app->make(Request::class);
            return new JwtUserGuard($useRepository, $request);
        });
    }
}
