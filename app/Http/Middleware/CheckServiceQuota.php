<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Artisan;

class CheckServiceQuota
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) abort(403);

        // null = unlimited (pro/premium); free = 3
        $quota = $user->serviceQuota();

        if ($quota !== null) {
            $artisanId = Artisan::where('user_id', $user->id)->value('id');
            $count = $artisanId ? Service::where('artisan_id', $artisanId)->count() : 0;

            if ($count >= $quota) {
                return redirect()
                    ->route('artisan.services.index')
                    ->with('error', "Limite atteinte : vous pouvez créer jusqu’à {$quota} services. Passez à Pro/Premium pour lever la limite.");
            }
        }

        return $next($request);
    }
}
