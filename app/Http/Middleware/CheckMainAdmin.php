<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMainAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    if (session('username') !== 'admin') {
        return redirect()->route('home')->with(
            'access_denied',
            "You don't have permission to access this section."
        );
    }

    return $next($request);
}
}
