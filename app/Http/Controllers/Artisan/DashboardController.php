<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use App\Models\Demande;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user   = Auth::user();
        $userId = (int)($user?->id ?? 0);

        // Profil artisan (lié à ce user)
        $artisan = Artisan::select('id','user_id')->where('user_id', $userId)->first();

        // Base query des demandes adressées à cet artisan
        $base = Demande::query();

        $base->where(function ($q) use ($userId, $artisan) {
            // demandes.artisan_id = users.id (référence adoptée)
            if (Schema::hasColumn('demandes','artisan_id')) {
                $q->where('artisan_id', $userId);
            }

            // Fallback via services (si présent dans ta DB)
            if (
                $artisan &&
                Schema::hasColumn('demandes','service_id') &&
                Schema::hasColumn('services','artisan_id')
            ) {
                $serviceIds = Service::where('artisan_id', $artisan->id)->pluck('id');
                if ($serviceIds->isNotEmpty()) {
                    $q->orWhereIn('service_id', $serviceIds);
                }
            }
        });

        // ---------- Stats ----------
        $countsAll = (clone $base)->count();

        $countsNouvelle = (clone $base)->when(true, function ($q) {
            if (Schema::hasColumn('demandes','status')) {
                $q->where('status','nouvelle');
            } elseif (Schema::hasColumn('demandes','etat')) {
                $q->where('etat','nouvelle');
            } elseif (Schema::hasColumn('demandes','is_completed')) {
                $q->where('is_completed',0);
            }
        })->count();

        $countsEnCours = (clone $base)->when(true, function ($q) {
            if (Schema::hasColumn('demandes','status')) {
                $q->whereIn('status',['nouvelle','en_cours']);
            } elseif (Schema::hasColumn('demandes','etat')) {
                $q->whereIn('etat',['nouvelle','en cours']);
            } elseif (Schema::hasColumn('demandes','is_completed')) {
                $q->where('is_completed',0);
            }
        })->count();

        $countsTerminees = (clone $base)->when(true, function ($q) {
            if (Schema::hasColumn('demandes','status')) {
                $q->where('status','terminee');
            } elseif (Schema::hasColumn('demandes','etat')) {
                $q->where('etat','terminee');
            } elseif (Schema::hasColumn('demandes','is_completed')) {
                $q->where('is_completed',1);
            }
        })->count();

        // ---------- Demandes récentes ----------
        // ⚠️ IMPORTANT : on précise les colonnes côté relations pour ne PAS inclure "users.name"
        $recentDemandes = (clone $base)
            ->with([
                'client:id,nom,prenom,email,telephone,photo',  // PAS de 'name'
                'service:id,titre,title',
            ])
            ->latest('id')
            ->take(8)
            ->get();

        // ---------- Séries mensuelles (année courante) ----------
        $year = now()->year;
        $monthly = (clone $base)
            ->selectRaw('MONTH(created_at) as m, COUNT(*) as c')
            ->whereYear('created_at', $year)
            ->groupBy('m')
            ->pluck('c','m');

        $labels = [];
        $values = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = \Carbon\Carbon::create()->month($i)->locale('fr')->isoFormat('MMM');
            $values[] = (int)($monthly[$i] ?? 0);
        }

        // ---------- Messages non lus (placeholder si tu n’as pas encore la logique) ----------
        $messagesNonLus = 0;

        $stats = [
            'demandes_total'    => $countsAll,
            'demandes_en_cours' => $countsEnCours,
            'nouvelles'         => $countsNouvelle,
            'en_cours'          => $countsEnCours,
            'terminees'         => $countsTerminees,
            'annulees'          => 0,
            'messages_non_lus'  => $messagesNonLus,
        ];

        return view('artisan.dashboard', [
            'artisan'         => $artisan,
            'stats'           => $stats,
            'recentDemandes'  => $recentDemandes,
            'monthlyLabels'   => $labels,
            'monthlyCounts'   => $values,
            // placeholders éventuels utilisés par la vue :
            'upcomingRdv'     => collect(),
            'recentMessages'  => collect(),
        ]);
    }
}
