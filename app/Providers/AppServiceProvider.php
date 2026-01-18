<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * Enable strict mode for Eloquent models in development
         * This prevents common mistakes like accessing non-existent attributes
         */
        Model::shouldBeStrict(!app()->isProduction());

        /**
         * Prevent lazy loading in production
         * This helps identify N+1 query problems during development
         */
        if (app()->isProduction()) {
            Model::preventLazyLoading();
        }
    }
}
