<?php

/**
 * Description of NovaPoshtaServiceProvider.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta;

use Illuminate\Support\ServiceProvider;

class NovaPoshtaServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../../config/nova-poshta-api-sdk.php' => config_path('nova-poshta-api-sdk.php'),
        ]);
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../../config/nova-poshta-api-sdk.php',
            'nova-poshta-api-sdk',
        );
    }
}
