<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPaidStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->status !== '1') {
            // return redirect()->route('dashboard');
            return redirect()->route('pay-registration-fee');
            // abort(403, 'Your account is not active. Please contact support.');
        }
        return $next($request);
    }
}
