<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use App\Models\Service;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DemandeController extends Controller
{
    /**
     * Liste paginée avec filtres (statut, recherche)
     */
    public function index(Request $request)
    {
        $user   = Auth::user();
        $userId = (int)($user?->id ?? 0);

        // Profil artisan (artisans.id lié à ce users.id)
        $artisan = Artisan::select('id','user_id')->where('user_id', $userId)->first();

        // Base query (⚠️ on précise les colonnes pour éviter "users.name")
        $base = Demande::query()->with([
            'client:id,nom,prenom,email,telephone,photo',
            'service:id,titre,title',
        ]);

        // Afficher les demandes adressées à l'artisan (users.id)
        // + fallback: demandes liées aux services créés par ce profil artisan
        $base->where(function ($q) use ($userId, $artisan) {
            if (Schema::hasColumn('demandes', 'artisan_id')) {
                $q->where('artisan_id', $userId);
            }
            if (
                $artisan &&
                Schema::hasColumn('demandes', 'service_id') &&
                Schema::hasColumn('services', 'artisan_id')
            ) {
                $serviceIds = Service::where('artisan_id', $artisan->id)->pluck('id');
                if ($serviceIds->isNotEmpty()) {
                    $q->orWhereIn('service_id', $serviceIds);
                }
            }
        });

        // --- Filtres ---
        $status = $request->string('status')->lower()->value();
        $search = $request->string('q')->trim()->value();

        if ($status) {
            if (Schema::hasColumn('demandes','status')) {
                if ($status === 'terminee') {
                    $base->where('status','terminee');
                } elseif ($status === 'en_cours') {
                    $base->whereIn('status', ['nouvelle','en_cours']);
                } elseif ($status === 'nouvelle') {
                    $base->where('status','nouvelle');
                }
            } elseif (Schema::hasColumn('demandes','etat')) {
                if ($status === 'terminee') {
                    $base->where('etat','terminee');
                } elseif ($status === 'en_cours') {
                    $base->whereIn('etat', ['nouvelle','en cours']);
                } elseif ($status === 'nouvelle') {
                    $base->where('etat','nouvelle');
                }
            } elseif (Schema::hasColumn('demandes','is_completed')) {
                if ($status === 'terminee') {
                    $base->where('is_completed',1);
                } elseif ($status === 'en_cours' || $status === 'nouvelle') {
                    $base->where('is_completed',0);
                }
            }
        }

        if ($search) {
            $base->where(function ($q) use ($search) {
                foreach (['titre','title','description','details','adresse','lieu'] as $col) {
                    if (Schema::hasColumn('demandes', $col)) {
                        $q->orWhere($col,'like',"%{$search}%");
                    }
                }
                // Client (⚠️ pas de 'name' dans users)
                $q->orWhereHas('client', function ($qc) use ($search) {
                    $qc->where('nom','like',"%{$search}%")
                       ->orWhere('prenom','like',"%{$search}%")
                       ->orWhere('email','like',"%{$search}%");
                });
                // Service (relation si présente)
                $q->orWhereHas('service', function ($qs) use ($search) {
                    $qs->where('titre','like',"%{$search}%")
                       ->orWhere('title','like',"%{$search}%");
                });
            });
        }

        $demandes = $base->latest('id')->paginate(12)->withQueryString();

        // Stats rapides pour les chips
        $counts = [
            'all'       => (clone $base)->count(),
            'nouvelle'  => (clone $base)->when(true, function ($q) {
                if (Schema::hasColumn('demandes','status')) {
                    $q->where('status','nouvelle');
                } elseif (Schema::hasColumn('demandes','etat')) {
                    $q->where('etat','nouvelle');
                } elseif (Schema::hasColumn('demandes','is_completed')) {
                    $q->where('is_completed',0);
                }
            })->count(),
            'en_cours'  => (clone $base)->when(true, function ($q) {
                if (Schema::hasColumn('demandes','status')) {
                    $q->whereIn('status',['nouvelle','en_cours']);
                } elseif (Schema::hasColumn('demandes','etat')) {
                    $q->whereIn('etat',['nouvelle','en cours']);
                } elseif (Schema::hasColumn('demandes','is_completed')) {
                    $q->where('is_completed',0);
                }
            })->count(),
            'terminee'  => (clone $base)->when(true, function ($q) {
                if (Schema::hasColumn('demandes','status')) {
                    $q->where('status','terminee');
                } elseif (Schema::hasColumn('demandes','etat')) {
                    $q->where('etat','terminee');
                } elseif (Schema::hasColumn('demandes','is_completed')) {
                    $q->where('is_completed',1);
                }
            })->count(),
        ];

        return view('artisan.demandes.index', compact('demandes','counts','status','search'));
    }

    /**
     * Détail d’une demande
     */
    public function show(Demande $demande)
    {
        // ⚠️ relations avec colonnes existantes uniquement
        $demande->load([
            'client:id,nom,prenom,email,telephone,photo',
            'service:id,titre,title',
        ]);

        return view('artisan.demandes.show', compact('demande'));
    }

    /**
     * Mise à jour du statut (PATCH /artisan/demandes/{demande}/status)
     * Accepte: nouvelle | en_cours | terminee
     */
    public function updateStatus(Request $request, Demande $demande)
    {
        $request->validate([
            'status' => 'required|string|in:nouvelle,en_cours,terminee'
        ]);

        $status = $request->string('status')->value();

        if (Schema::hasColumn('demandes','status')) {
            $demande->status = $status;
        } elseif (Schema::hasColumn('demandes','etat')) {
            $demande->etat = $status === 'en_cours' ? 'en cours' : $status;
        } elseif (Schema::hasColumn('demandes','is_completed')) {
            $demande->is_completed = ($status === 'terminee') ? 1 : 0;
        }

        $demande->save();

        return back()->with('success','Statut mis à jour.');
    }

    /**
     * Suppression (optionnelle)
     */
    public function destroy(Demande $demande)
    {
        $demande->delete();
        return redirect()->route('artisan.demandes.index')->with('success','Demande supprimée.');
    }
}
