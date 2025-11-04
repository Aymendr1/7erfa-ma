<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route as R;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    /** Récupération robuste des notifs (relation -> fallback DB) */
    protected function fetchNotifications($user)
    {
        // Essaye la relation standard
        $q = $user->notifications();

        // Si jamais la relation est absente/vide dans ton contexte, on fallback
        // directement sur la table 'notifications'
        return $q->orderBy('created_at', 'desc')->take(20)->get()->whenEmpty(function () use ($user) {
            return DatabaseNotification::query()
                ->where('notifiable_type', get_class($user))
                ->where('notifiable_id', $user->getKey())
                ->orderBy('created_at', 'desc')
                ->take(20)
                ->get();
        });
    }

    public function index()
    {
        $user = Auth::user();

        $items = $this->fetchNotifications($user)
            ->map(function ($n) {
                // Certains notifications peuvent utiliser title/message/body
                $data = (array) $n->data;
                $text = $data['text']
                    ?? $data['title']
                    ?? $data['message']
                    ?? $data['body']
                    ?? 'Notification';

                return [
                    'id'         => $n->id,
                    'text'       => $text,
                    // Toujours passer par la route centrale d’ouverture
                    'url'        => route('notifications.open', $n->id),
                    'read_at'    => $n->read_at,
                    'created_at' => optional($n->created_at)->diffForHumans(),
                ];
            });

        return response()->json($items);
    }

    public function markAllRead()
    {
        $user = Auth::user();

        // Marque via relation + fallback direct table si besoin
        $user->notifications()->whereNull('read_at')->update(['read_at' => now()]);
        DatabaseNotification::query()
            ->where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->getKey())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['status' => 'ok']);
        }

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    public function unreadCount()
    {
        $user = Auth::user();

        $count = $user->notifications()->whereNull('read_at')->count();

        // Fallback si nécessaire
        if ($count === 0) {
            $count = DatabaseNotification::query()
                ->where('notifiable_type', get_class($user))
                ->where('notifiable_id', $user->getKey())
                ->whereNull('read_at')
                ->count();
        }

        return response()->json(['count' => $count]);
    }

    /** Page HTML "Voir tout" (pagination) */
    public function page()
    {
        $user = Auth::user();

        // utilise la relation si possible, sinon fallback DB
        $items = $user->notifications()->orderBy('created_at', 'desc')->paginate(20);
        if ($items->isEmpty()) {
            $items = DatabaseNotification::query()
                ->where('notifiable_type', get_class($user))
                ->where('notifiable_id', $user->getKey())
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        $view = request()->is('admin/*')
            ? 'admin.notifications.index'
            : 'artisan.notifications.index';

        return view($view, compact('items'));
    }

    /** ✅ Ouvrir une notif: la marquer lue puis rediriger intelligemment */
    public function open(string $notification)
    {
        $user = Auth::user();

        // Charge d’abord via la relation
        $n = $user->notifications()->whereKey($notification)->first();

        // Fallback direct DB si aucune trouvée (mais toujours scoped à l’utilisateur)
        if (!$n) {
            $n = DatabaseNotification::query()
                ->where('id', $notification)
                ->where('notifiable_type', get_class($user))
                ->where('notifiable_id', $user->getKey())
                ->firstOrFail();
        }

        if (is_null($n->read_at)) {
            $n->forceFill(['read_at' => now()])->save();
        }

        $data = (array) $n->data;

        $role = $user->role ?? null;
        $kind = mb_strtolower((string) ($data['kind'] ?? $data['type'] ?? ''));
        $text = mb_strtolower((string) ($data['text'] ?? $data['title'] ?? $data['message'] ?? $data['body'] ?? ''));

        $has = function (string $needle) use ($kind, $text): bool {
            return str_contains($kind, $needle) || str_contains($text, $needle);
        };

        $go = function (string $name) {
            return R::has($name) ? redirect()->route($name) : null;
        };

        // ---- Routage par mots-clés

        if ($has('demande') || $has('devis')) {
            if ($role === 'admin') { if ($r = $go('admin.demandes.index')) return $r; }
            else { if ($r = $go('artisan.demandes.index')) return $r; }
        }

        if ($has('avis') || $has('review') || $has('commentaire') || $has('comment')) {
            if ($role !== 'admin') { if ($r = $go('artisan.reviews.index')) return $r; }
            else { if ($r = $go('admin.notifications.page')) return $r; }
        }

        // 🔎 élargit aux notifs du formulaire de contact
        if ($has('message') || $has('contact') || $has('formulaire') || $has('contactez')) {
            if ($role === 'admin') { if ($r = $go('admin.messages.index')) return $r; }
            else { if ($r = $go('artisan.messages.index')) return $r; }
        }

        if ($has('chat')) {
            if ($role === 'admin') { if ($r = $go('admin.chat.index')) return $r; }
            else { if ($r = $go('artisan.messages.index')) return $r; }
        }

        if ($has('service') || $has('offre') || $has('like')) {
            if ($role === 'admin') { if ($r = $go('admin.services.index')) return $r; }
            else { if ($r = $go('artisan.services.index')) return $r; }
        }

        if ($has('payment') || $has('paiement') || $has('virement') || $has('bank') || $has('transfer')) {
            if ($role === 'admin') { if ($r = $go('admin.virements.index')) return $r; }
            else { if ($r = $go('artisan.plan.index')) return $r; }
        }

        // Fallbacks
        if ($role === 'admin') {
            if ($r = $go('admin.notifications.page')) return $r;
            if ($r = $go('admin.dashboard')) return $r;
        } else {
            if ($r = $go('artisan.notifications.page')) return $r;
            if ($r = $go('me.notifications.page')) return $r;
            if ($r = $go('artisan.dashboard')) return $r;
        }

        return back();
}
}