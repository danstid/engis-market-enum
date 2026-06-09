<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectEnumerators
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->hasRole('enumerator')) {
            return redirect()->route('enumerator.app');
        }

        return $next($request);
    }
}