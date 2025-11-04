<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Liste des services (recherche + pagination).
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $services = Service::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($q2) use ($q) {
                    // Recherche texte
                    $q2->where('titre', 'like', "%{$q}%")
                       ->orWhere('description', 'like', "%{$q}%");

                    // Si recherche numérique -> matcher id/prix aussi
                    if (is_numeric($q)) {
                        $q2->orWhere('id', (int) $q)
                           ->orWhere('prix', (float) $q);
                    }
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', [
            'services' => $services,
            'q'        => $q,
        ]);
    }

    /**
     * Fiche détail (Voir).
     * On charge l'artisan et son user pour exposer l'owner (users.id) afin
     * d'alimenter plus tard demandes.artisan_id lors de la création d’une demande.
     */
    public function show(Service $service)
    {
        // Charger prudemment les relations utiles (aucune incidence si absentes)
        // Sélection minimale pour récupérer l’owner users.id proprement
        $service->loadMissing([
            'category',
            'artisan:id,user_id',
            'artisan.user:id,prenom,nom', // pour un libellé joli
        ]);

        // URL d'image publique si disponible (storage:link, dossier images/, etc.)
        $imageUrl = null;
        if (!empty($service->image)) {
            if (Storage::disk('public')->exists($service->image)) {
                $imageUrl = Storage::url($service->image);
            } elseif (Storage::disk('public')->exists('services/'.$service->image)) {
                $imageUrl = Storage::url('services/'.$service->image);
            } elseif (is_file(public_path('images/'.$service->image))) {
                $imageUrl = asset('images/'.$service->image);
            }
        }
        $imageUrl = $imageUrl ?: asset('images/placeholder-service.jpg');

        // Libellé catégorie
        $categoryLabel = $service->category_id ? 'Catégorie #'.$service->category_id : '—';
        if ($service->relationLoaded('category') && $service->category) {
            $categoryLabel =
                $service->category->titre
                ?? $service->category->nom
                ?? $service->category->name
                ?? ('#'.$service->category_id);
        }

        // Libellé artisan + owner users.id (clé dont on a besoin pour demandes.artisan_id)
        $artisanLabel   = $service->artisan_id ? 'Artisan #'.$service->artisan_id : '—';
        $artisanUserId  = $service->artisan->user_id ?? null; // <-- users.id du propriétaire du service

        if ($service->relationLoaded('artisan') && $service->artisan) {
            $pretty = trim(
                (string) optional($service->artisan->user)->prenom .' '.
                (string) optional($service->artisan->user)->nom
            );

            $artisanLabel = $pretty !== ''
                ? $pretty
                : ($service->artisan->name
                    ?? $service->artisan->nom
                    ?? $service->artisan->titre
                    ?? ('#'.$service->artisan_id));
        }

        // Passe explicitement artisanUserId à la vue : c’est l’ID à mettre dans demandes.artisan_id
        return view('admin.services.show', compact(
            'service',
            'imageUrl',
            'categoryLabel',
            'artisanLabel',
            'artisanUserId'
        ));
    }

    /**
     * Suppression d’un service (avec tentative de suppression du fichier image).
     */
    public function destroy(Service $service): RedirectResponse
    {
        try {
            // Supprimer l'image si présente (quelques emplacements classiques)
            if (!empty($service->image)) {
                foreach ([$service->image, 'services/'.$service->image] as $path) {
                    try { Storage::disk('public')->delete($path); } catch (\Throwable $e) {}
                }
                $publicPath = public_path('images/'.$service->image);
                if (is_file($publicPath)) @unlink($publicPath);
            }

            $service->delete();

            return back()->with('success', 'Service supprimé avec succès.');
        } catch (QueryException $e) {
            return back()->with('error', "Impossible de supprimer ce service car il est lié à d'autres données.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }
}
