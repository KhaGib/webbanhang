<?php

namespace App\Providers;

use App\Contracts\DemoServiceInterface;
use App\Services\DemoService;
use Illuminate\Support\ServiceProvider;

class DemoProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
         $this->app->bind(DemoServiceInterface::class, DemoService::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
