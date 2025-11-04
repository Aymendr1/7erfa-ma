<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Liste des avis de l’artisan connecté
     * Filtres: q (recherche), rating_min, sort (recent|rating_desc|rating_asc)
     */
    public function index(Request $request)
    {
        $userId  = (int) Auth::id();

        // Il y a 2 façons de rattacher un avis :
        // - avis.user_artisan_id = users.id du propriétaire (c’est ton cas)
        // On filtre donc directement par l’ID utilisateur connecté.
        $base = Avis::query()
            ->where('user_artisan_id', $userId)
            ->with([
                'client:id,prenom,nom,email,photo',
                'service:id,titre',
            ])
            // votes utiles (helpful / not helpful)
            ->withCount([
                'votes as helpful_up'   => fn($q) => $q->where('vote', 1),
                'votes as helpful_down' => fn($q) => $q->where('vote', -1),
            ]);

        // Filtres
        $q         = trim((string) $request->get('q', ''));
        $ratingMin = $request->get('rating_min');
        $sort      = $request->get('sort', 'recent');

        if ($q !== '') {
            $base->where(function ($w) use ($q) {
                $w->where('commentaire', 'like', "%{$q}%")
                  ->orWhereHas('client', function ($c) use ($q) {
                      $c->where(DB::raw("CONCAT(COALESCE(prenom,''),' ',COALESCE(nom,''))"), 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                  })
                  ->orWhereHas('service', fn($s) => $s->where('titre', 'like', "%{$q}%"));
            });
        }

        if (is_numeric($ratingMin)) {
            $base->where('note', '>=', (int) $ratingMin);
        }

        // Tri
        switch ($sort) {
            case 'rating_desc': $base->orderByDesc('note')->orderByDesc('id'); break;
            case 'rating_asc':  $base->orderBy('note')->orderByDesc('id');     break;
            default:            $base->latest('id');                            break; // recent
        }

        // Stats (moyenne + répartition)
        $statsQuery = Avis::where('user_artisan_id', $userId);
        $average    = round((float) ($statsQuery->avg('note') ?? 0), 1);
        $total      = (int) $statsQuery->count();

        $byStars = Avis::where('user_artisan_id', $userId)
            ->select('note', DB::raw('COUNT(*) as c'))
            ->groupBy('note')
            ->pluck('c', 'note'); // ex: [5=>10, 4=>3, ...]

        // Pagination
        $avis = $base->paginate(12)->withQueryString();

        return view('artisan.reviews.index', [
            'avis'      => $avis,
            'average'   => $average,
            'total'     => $total,
            'byStars'   => $byStars,
            'filters'   => [
                'q'          => $q,
                'rating_min' => $ratingMin,
                'sort'       => $sort,
            ],
        ]);
    }
}
