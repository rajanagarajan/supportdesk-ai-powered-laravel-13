<?php

use Illuminate\Support\Facades\Route;
use App\Models\Customer;
use App\Models\Ticket;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketAiController;
use App\Http\Middleware\BlockDemoWrites;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/test-route', function () {
//     return 'This is a test route.';
// });

/*Route::get('/dashboard', function () {
    return view('dashboard', [
        'customers' => Customer::count(),
        'tickets' => Ticket::count(),
        'openTickets' => Ticket::where('status', 'open')->count(),
        'resolvedTickets' => Ticket::where('status', 'resolved')->count(),
    ]);
});
Route::get('/customers', function () {
    $customers = \App\Models\Customer::latest()->get();

    return view('customers', compact('customers'));
});
Route::get('/tickets', function () {
    $tickets = \App\Models\Ticket::with('customer')->latest()->get();

    return view('tickets', compact('tickets'));
});
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect('/dashboard')
        : redirect('/login');
});

Route::get('/login', [WebAuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [WebAuthController::class, 'login']);

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'customers' => \App\Models\Customer::count(),
            'tickets' => \App\Models\Ticket::count(),
            'openTickets' => \App\Models\Ticket::where('status', 'open')->count(),
            'resolvedTickets' => \App\Models\Ticket::where('status', 'resolved')->count(),
        ]);
    });

    Route::get('/customers', function () {
        $customers = \App\Models\Customer::latest()->get();
        return view('customers', compact('customers'));
    });

    Route::get('/tickets', function () {
        $tickets = \App\Models\Ticket::with('customer')->latest()->get();
        return view('tickets', compact('tickets'));
    });

    Route::middleware(BlockDemoWrites::class)->group(function () {

        Route::post('/customers', [CustomerController::class, 'store']);
        Route::put('/customers/{customer}', [CustomerController::class, 'update']);
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy']);

        Route::post('/tickets', [TicketController::class, 'store']);
        Route::put('/tickets/{ticket}', [TicketController::class, 'update']);
        Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy']);

    });

    Route::post('/tickets/{ticket}/ai', TicketAiController::class)
        ->middleware('throttle:15,1')
        ->name('tickets.ai');

});