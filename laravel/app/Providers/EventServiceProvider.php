<?php

namespace App\Providers;

//use Illuminate\Support\ServiceProvider;
use App\Events\OrderProcessed;
use App\Listeners\LogOrderProcessed;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;


class EventServiceProvider extends ServiceProvider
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
        //
    }


    protected $listen = [
        OrderProcessed::class => [
            LogOrderProcessed::class,
        ],
    ];
}
