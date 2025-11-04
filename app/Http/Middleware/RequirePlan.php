<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequirePlan
{
    public function handle(Request $request, Closure $next, string $min = 'pro')
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $levels = ['free' => 0, 'pro' => 1, 'premium' => 2];
        $have   = $levels[$user->subscription_plan ?? 'free'] ?? 0;
        $need   = $levels[$min] ?? 0;

        // expired = treated as free
        $expired = optional($user->subscription_ends_at)->isPast();

        if ($have < $need || $expired) {
            return redirect()->route('pricing')
                ->with('error', "Cette fonctionnalité nécessite un plan {$min}.");
        }

        return $next($request);
    }
}
