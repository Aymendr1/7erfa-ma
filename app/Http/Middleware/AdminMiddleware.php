<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            // Pas connecté → redirection login
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin') {
            // Si pas admin → redirection vers home
            return redirect()->route('home')->with('error', 'Accès refusé.');
        }

        return $next($request);
}
}