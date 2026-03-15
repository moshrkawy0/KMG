<?php

namespace App\Providers;

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->alias(
            \Artesaos\SEOTools\SEOTools::class,
            'seotools'
        );
    }

    public function boot(): void
    {
        //
    }
}
