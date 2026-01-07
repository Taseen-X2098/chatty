<?php

namespace App\Providers;

use PDO;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Events\StatementPrepared;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        \App\Events\ChatEvent::class => [
            \App\Listeners\ChatListener::class,
        ],
        \App\Events\ChatImageEvent::class => []
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen(StatementPrepared::class, function($event) {
            $event->statement->setFetchMode(PDO::FETCH_ASSOC);
        });
    }
}
