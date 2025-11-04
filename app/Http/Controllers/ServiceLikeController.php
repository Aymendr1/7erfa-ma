<?php

// app/Http/Controllers/ServiceLikeController.php
namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceLike;
use Illuminate\Http\Request;

// 🔔 Notifs (imports ajoutés)
use App\Models\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\UserEventNotification;
use App\Notifications\SimpleNotification;

class ServiceLikeController extends Controller
{
    public function toggle(Request $request, Service $service)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'unauthorized'], 401);
        }

        $existing = ServiceLike::where('service_id', $service->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            ServiceLike::create([
                'service_id' => $service->id,
                'user_id'    => $user->id,
            ]);
            $liked = true;
        }

        // 🔔 Si like ajouté → notifier l'artisan propriétaire du service
        if ($liked === true) {
            // retrouver l'utilisateur (notifiable) de l'artisan propriétaire
            $artisan = Artisan::select('id', 'user_id')->find($service->artisan_id);
            if ($artisan && $artisan->user_id) {
                $artisanUser = User::find($artisan->user_id);
                if ($artisanUser) {
                    $clientName = $user->name ?? 'Un utilisateur';
                    $titre      = $service->titre ?? 'un service';
                    $text       = "{$clientName} a aimé votre service « {$titre} »";
                    // vers la page publique du service
                    $url        = route('services.show', $service->id);

                    $artisanUser->notify(new SimpleNotification($text, $url));

                }
            }
        }

        // ✅ Corrige le bug: utiliser une seule variable cohérente
        $likedNow = $liked;

        if ($request->ajax()) {
            $count = ServiceLike::where('service_id', $service->id)->count();
            return response()->json(['liked' => $likedNow, 'count' => $count]);
        }

        return back(); // non-AJAX: go back to the same page
}
}