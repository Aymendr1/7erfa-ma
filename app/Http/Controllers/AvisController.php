<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Service;
use App\Models\Artisan;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\SimpleNotification;

class AvisController extends Controller
{
    /** POST: créer un avis pour un service (auth requis via middleware) */
    public function store(Request $request, $id)
    {
        // On ne force pas nom/email car ils ne sont pas stockés dans la table 'avis'
        $data = $request->validate([
            'note'   => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:2000',
            'nom'    => 'nullable|string|max:255',
            'email'  => 'nullable|email|max:255',
        ]);

        // La route est protégée par 'auth', mais on sécurise au cas où
        $userId = auth()->id();
        if (!$userId) {
            return redirect()->route('login')
                ->with('error', 'Veuillez vous connecter pour laisser un avis.');
        }

        // On récupère juste ce qu'il faut
        $service = Service::select('id', 'artisan_id')->findOrFail($id);

        // 1) Cas normal : services.artisan_id -> artisans.id -> artisans.user_id
        $artisanUserId = Artisan::where('id', $service->artisan_id)->value('user_id');

        // 2) Legacy fallback : services.artisan_id contient déjà un users.id
        if (!$artisanUserId && User::where('id', $service->artisan_id)->exists()) {
            $artisanUserId = (int) $service->artisan_id;
        }

        // 3) Toujours rien ? on stoppe proprement.
        if (!$artisanUserId) {
            return back()
                ->withErrors("Ce service n'est pas relié à un artisan valide (artisan_id={$service->artisan_id}).")
                ->withInput();
        }

        // --- Création de l'avis ---
        $avis = Avis::create([
            'user_client_id'  => $userId,             // auteur (users.id)
            'user_artisan_id' => $artisanUserId,      // propriétaire (users.id)
            'service_id'      => $service->id,
            'note'            => (int) $data['note'],
            'commentaire'     => $data['review'] ?? null,
            'photos'          => [],                  // à gérer si upload plus tard
            'date'            => now(),
        ]);

        // --- 🔔 Notification à l’artisan propriétaire ---
        try {
            $artisanUser = User::find($artisanUserId);
            if ($artisanUser) {
                $clientName   = optional(auth()->user())->name ?? 'Un client';
                $serviceTitle = Service::where('id', $service->id)->value('titre') ?: 'votre service';
                // Lien vers la page du service (ancre optionnelle sur l’avis)
                $url          = route('services.show', $service->id) . '#avis-' . $avis->id;

                $text = "{$clientName} a laissé un avis sur votre service « {$serviceTitle} »";
                $artisanUser->notify(new SimpleNotification($text, $url));
            }
        } catch (\Throwable $e) {
            // on log l'erreur mais on ne casse pas le flux utilisateur
            report($e);
        }

      return redirect()
    ->route('services.show', $id)
    ->with('avis_success', 'Merci pour votre avis !');
    }

    /** Listing JSON (optionnel) */
    public function index($id)
    {
        $avis = Avis::with('client:id,prenom,nom,photo')
            ->where('service_id', $id)
            ->latest()
            ->paginate(10);

        return response()->json($avis);
    }

    /** Ajax "voir plus" : renvoie 2 avis supplémentaires à partir d’un offset */
    public function loadMore($id, Request $request)
    {
        $offset = (int) $request->query('offset', 0);
        $take   = (int) $request->query('take', 2); // 👈 default was 2

        $items = Avis::with('client:id,prenom,nom,photo')
            ->where('service_id', $id)
            ->orderBy('created_at','desc')
            ->skip((int) $request->query('offset', 0))
            ->take(2)
            ->get();

        $html = '';
        foreach ($items as $a) {
            $html .= view('partials.avis-item', ['avis' => $a])->render();
        }

        $count = Avis::where('service_id', $id)->count();

        return response()->json([
            'html'  => $html,
            'count' => $count,
            'added' => $items->count(),
   ]);
}
}