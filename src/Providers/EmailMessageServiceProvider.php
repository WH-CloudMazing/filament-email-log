<?php

namespace Cloudmazing\FilamentEmailLog\Providers;

use Cloudmazing\FilamentEmailLog\Listeners\FilamentEmailLogger;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;
use Illuminate\Mail\Events\MessageSent;

class EmailMessageServiceProvider extends EventServiceProvider
{
    protected $listen = [
        MessageSent::class => [
            FilamentEmailLogger::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }
}
