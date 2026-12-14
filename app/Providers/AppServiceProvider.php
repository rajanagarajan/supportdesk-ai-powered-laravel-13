<?php

namespace App\Providers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Cache;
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
        // Editing a ticket invalidates its cached assistant result (web + API).
        Ticket::updated(function (Ticket $ticket) {
            Cache::forget('ticket:'.$ticket->id.':ai:v1');
        });
    }
}
