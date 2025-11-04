<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class OpenNotificationController extends Controller
{
    public function __invoke(string $notification)
    {
        $user = Auth::user() ?? abort(403);

        // Récupère la notification de l'utilisateur (UUID string OK)
        $n = $user->notifications()->whereKey($notification)->firstOrFail();

        // Marquer comme lue
        if (is_null($n->read_at)) {
            $n->markAsRead();
        }

        // Trouver la bonne route dashboard
        $route = $this->resolveRoute($user, $n);

        if ($route && Route::has($route)) {
            return redirect()->route($route);
        }

        // Fallbacks "propres" s'il manque une route cible
        if ($this->isAdmin($user) && Route::has('admin.notifications.page')) {
            return redirect()->route('admin.notifications.page');
        }
        if (!$this->isAdmin($user) && Route::has('artisan.notifications.page')) {
            return redirect()->route('artisan.notifications.page');
        }
        if (Route::has('me.notifications.page')) {
            return redirect()->route('me.notifications.page');
        }

        return back();
    }

    /**
     * Devine la route dashboard cible en fonction du type de la notif.
     */
    protected function resolveRoute($user, $notification): ?string
{
    $isAdmin = $this->isAdmin($user);
    $data    = $notification->data ?? [];

    // 🔎 On agrège toutes les sources possibles: kind, type, category, event, title, text
    $kind    = Str::lower((string) ($data['kind'] ?? ''));
    $type    = Str::lower((string) ($data['type'] ?? $data['category'] ?? $data['event'] ?? class_basename($notification->type ?? '')));
    $title   = Str::lower((string) ($data['title'] ?? ''));
    $text    = Str::lower((string) ($data['text'] ?? ''));

    // Une seule "haystack" pour simplifier la recherche de mots-clés
    $hay     = trim("{$kind} {$type} {$title} {$text}");

    // Cherche un mot-clé dans $hay et renvoie la route si elle existe
    $guess = function (array $map) use ($hay) {
        foreach ($map as $keyword => $routeName) {
            if (Str::contains($hay, $keyword) && \Illuminate\Support\Facades\Route::has($routeName)) {
                return $routeName;
            }
        }
        return null;
    };

    if ($isAdmin) {
        // 🔵 ADMIN
        $map = [
            'demande'   => 'admin.demandes.index',
            'devis'     => 'admin.demandes.index',
            'mission'   => 'admin.demandes.index',
            'message'   => 'admin.messages.index',
            'chat'      => 'admin.chat.index',
            'comment'   => 'admin.blog.index',
            'avis'      => 'admin.services.index',
            'service'   => 'admin.services.index',
            'like'      => 'admin.services.index',

            // 💳 Paiements / Virements (ajouts + synonymes)
            'virement'  => 'admin.virements.index',
            'paiement'  => 'admin.virements.index',
            'payment'   => 'admin.virements.index',
            'bank'      => 'admin.virements.index',
            'banc'      => 'admin.virements.index',
            'banque'    => 'admin.virements.index',
            'transfert' => 'admin.virements.index',
        ];
        if ($route = $guess($map)) return $route;

        foreach (['admin.demandes.index','admin.messages.index','admin.dashboard'] as $r) {
            if (\Illuminate\Support\Facades\Route::has($r)) return $r;
        }
    } else {
        // 🟢 ARTISAN
        $map = [
            'demande'   => 'artisan.demandes.index',
            'devis'     => 'artisan.demandes.index',
            'mission'   => 'artisan.missions.index',
            'message'   => 'artisan.messages.index',
            'chat'      => 'artisan.messages.index',
            'avis'      => 'artisan.reviews.index',
            'comment'   => 'artisan.reviews.index',
            'service'   => 'artisan.services.index',
            'like'      => 'artisan.services.index',

            // 💳 Paiements / Virements (ajouts + synonymes)
            'plan'      => 'artisan.plan.index',
            'virement'  => 'artisan.plan.index',
            'paiement'  => 'artisan.plan.index',
            'payment'   => 'artisan.plan.index',
            'bank'      => 'artisan.plan.index',
            'banc'      => 'artisan.plan.index',
            'banque'    => 'artisan.plan.index',
            'transfert' => 'artisan.plan.index',
        ];
        if ($route = $guess($map)) return $route;

        foreach (['artisan.demandes.index','artisan.dashboard'] as $r) {
            if (\Illuminate\Support\Facades\Route::has($r)) return $r;
        }
    }

    return null;
}


    protected function isAdmin($user): bool
    {
        return (bool)(
            ($user->role ?? null) === 'admin'
            || ($user->is_admin ?? false)
            || (method_exists($user, 'hasRole') && $user->hasRole('admin'))
  );
}
}