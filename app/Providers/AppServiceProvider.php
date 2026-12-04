<?php

namespace App\Providers;

use App\Auth\JsonUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Auth::provider('json', function ($app, array $config) {
            return new JsonUserProvider($app->make(\App\Services\JsonDataStore::class));
        });
    }
}
