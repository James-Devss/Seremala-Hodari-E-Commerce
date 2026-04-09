<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is logged in AND has the admin email
        if (Auth::check() && Auth::user()->email === 'seremalahodariadmin@gmail.com') {
            // Allow them to proceed to the controller
            return $next($request); 
        }

        // Kick them out with a 403 error if they aren't the admin
        abort(403, 'UNAUTHORIZED ACTION: You do not have administrator access.');
    }
}