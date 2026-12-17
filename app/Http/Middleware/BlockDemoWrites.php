<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockDemoWrites
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()?->role === 'demo') {
            abort(403, 'Demo account is read-only.');
        }

        return $next($request);
    }
}