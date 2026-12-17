<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('logged_in') !== true) {
            return redirect()->route('login')
                ->withErrors(['login' => 'You must be logged in to access this page.']);
        }

        // Allow the request to continue
        return $next($request);
    }
}
