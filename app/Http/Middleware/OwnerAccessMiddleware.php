<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OwnerAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_owner) {
            abort(403, 'Access denied. Only Trixi (portfolio owner) can manage projects or read messages.');
        }

        return $next($request);
    }
}
