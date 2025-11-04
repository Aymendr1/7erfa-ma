<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ContactMessage;
use App\Models\User;
use App\Models\Artisan;
use App\Models\Service;
use App\Models\ServiceLike;
use App\Models\Avis;
use Illuminate\Support\Facades\DB;

class ArtisanController extends Controller
{
    public function index(Request $request)
{
    // ---------- query params ----------
    $q        = trim((string) $request->input('q', ''));
    $category = trim((string) $request->input('category', '')); // artisan.category (text)
    $city     = trim((string) $request->input('city', ''));     // clean city (e.g. "Casablanca")
    $dateKey  = trim((string) $request->input('date', ''));     // today|week|month|''
    $budget   = trim((string) $request->input('budget', ''));   // lt200|200-500|500-1000|gt1000|''
    $sort     = $request->input('sort', 'popular');

    // ✅ NEW
    $onlyReco = $request->boolean('recommended');

    // Map budget -> [min,max]
    $minB = null; $maxB = null;
    if ($budget !== '') {
        switch ($budget) {
            case 'lt200':     $maxB = 200; break;
            case '200-500':   $minB = 200; $maxB = 500; break;
            case '500-1000':  $minB = 500; $maxB = 1000; break;
            case 'gt1000':    $minB = 1000; break;
        }
    }

    $artisans = Artisan::query()
        ->with(['user:id,prenom,nom,telephone'])        // for names/phone
        ->withCount('avis')                              // avis_count
        ->withAvg('avis', 'note')                        // avis_avg_note

        // keyword: user name, category, description
        ->when($q !== '', function ($qb) use ($q) {
            $qb->where(function ($w) use ($q) {
                $w->where('category', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhereHas('user', function ($u) use ($q) {
                      $u->where('prenom', 'like', "%{$q}%")
                        ->orWhere('nom', 'like', "%{$q}%");
                  });
            });
        })

        // category (exact text match, case-insensitive)
        ->when($category !== '', function ($qb) use ($category) {
            $qb->whereRaw('LOWER(category) = ?', [mb_strtolower($category)]);
        })

        // city: compare against the city part after the last comma
        // e.g. "2 Mars, Casablanca" -> "Casablanca"
        ->when($city !== '', function ($qb) use ($city) {
            $qb->whereRaw(
                "LOWER(TRIM(SUBSTRING_INDEX(ville, ',', -1))) = ?",
                [mb_strtolower($city)]
            );
        })

        // date filter on artisans.created_at
        ->when($dateKey !== '', function ($qb) use ($dateKey) {
            if ($dateKey === 'today') {
                $qb->whereDate('created_at', today());
            } elseif ($dateKey === 'week') {
                $qb->where('created_at', '>=', now()->startOfWeek());
            } elseif ($dateKey === 'month') {
                $qb->where('created_at', '>=', now()->startOfMonth());
            }
        })

        // budget: only artisans WITH price_min & price_max,
        // and whose range overlaps the selected bucket
        ->when($budget !== '', function ($qb) use ($minB, $maxB) {
            $qb->whereNotNull('price_min')->whereNotNull('price_max');

            // overlap logic: (min <= bucket_max) AND (max >= bucket_min)
            if (!is_null($minB) && !is_null($maxB)) {
                $qb->where('price_min', '<=', $maxB)
                   ->where('price_max', '>=', $minB);
            } elseif (!is_null($minB)) {
                $qb->where('price_max', '>=', $minB);
            } elseif (!is_null($maxB)) {
                $qb->where('price_min', '<=', $maxB);
            }
        })

         // ✅ NEW: only artisans whose user is premium & active AND
        //        who have at least one service with AVG(note) >= 4
        ->when($onlyReco, function ($qb) {
            $qb->whereHas('user', function ($u) {
                    $u->where('plan', 'premium')
                      ->where(function ($q) {
                          $q->whereNull('plan_expires_at')
                            ->orWhere('plan_expires_at', '>', now());
                      });
                })
               ->whereIn('artisans.id', function ($q) {
                    $q->from('services as s')
                      ->join('avis as a', 'a.service_id', '=', 's.id')
                      ->select('s.artisan_id')
                      ->groupBy('s.id', 's.artisan_id')
                      ->havingRaw('AVG(a.note) >= 4');
               });
        });

    // sorting
    switch ($sort) {
        case 'recent':
            $artisans->orderByDesc('created_at'); break;
        case 'price_asc':
            $artisans->orderBy('price_min', 'asc'); break;
        case 'price_desc':
            $artisans->orderBy('price_max', 'desc'); break;
        case 'rating':
            $artisans->orderByDesc('avis_avg_note')->orderByDesc('avis_count'); break;
        case 'rating_asc':
            $artisans->orderBy('avis_avg_note', 'asc')->orderBy('avis_count', 'asc'); break;
        default: // popular
            $artisans->orderByDesc('avis_count')->orderByDesc('avis_avg_note')->orderByDesc('created_at'); break;
    }

    $artisans = $artisans->paginate(6)->withQueryString();

    // normalize for your Blade
    $artisans->getCollection()->transform(function ($a) {
        $u = $a->user;
        return [
            'id'            => $a->id,
            'image'         => $a->image,
            'prenom'        => $u->prenom ?? '',
            'nom'           => $u->nom ?? '',
            'telephone'     => $u->telephone ?? '',
            'category'      => $a->category ?? 'Service non précisé',
            'description'   => $a->description ?? 'Pas de description disponible.',
            'ville'         => $a->ville ?? 'Ville non précisée',   // keeps full string e.g. "2 Mars, Casablanca"
            'rating'        => number_format($a->avis_avg_note ?? 0, 1),
            'reviews_count' => (int) $a->avis_count,
            'price_min'     => $a->price_min,
            'price_max'     => $a->price_max,
        ];
    });

    // dropdown data (clean city names)
    $categories = Artisan::query()
        ->whereNotNull('category')->where('category','!=','')
        ->select('category')->distinct()->orderBy('category')->pluck('category');

    $cities = Artisan::query()
        ->whereNotNull('ville')->where('ville','!=','')
        ->selectRaw("TRIM(SUBSTRING_INDEX(ville, ',', -1)) AS city")
        ->distinct()
        ->orderBy('city')
        ->pluck('city');

    return view('artisans', [
        'artisans'   => $artisans,
        'categories' => $categories,
        'cities'     => $cities,      // dropdown shows "Casablanca", "Rabat", ...
    ]);
}


    // … keep your show() and loadMoreForArtisan() as they are


    public function show($id)
{
    $artisan = Artisan::with('user')->findOrFail($id);

    // All services + their images
    $services = Service::with('images')
        ->where('artisan_id', $artisan->id)
        ->latest()
        ->get();

    // ---- Likes (pre-mark liked + counts) ------------------------------------
    $userId = auth()->id();
    $svcIds = $services->pluck('id');

    // counts for each service on this page
    $likeCounts = [];
    if ($svcIds->isNotEmpty()) {
        $likeCounts = ServiceLike::whereIn('service_id', $svcIds)
            ->selectRaw('service_id, COUNT(*) as c')
            ->groupBy('service_id')
            ->pluck('c', 'service_id')
            ->all();
    }

    // which services this user liked
    $likedSet = [];
    if ($userId && $svcIds->isNotEmpty()) {
        $liked = ServiceLike::where('user_id', $userId)
            ->whereIn('service_id', $svcIds)
            ->pluck('service_id')
            ->all();
        $likedSet = array_fill_keys($liked, true);
    }

    // attach props for Blade
    $services->transform(function ($s) use ($likeCounts, $likedSet) {
        $s->likes_count = (int)($likeCounts[$s->id] ?? 0);
        $s->liked       = isset($likedSet[$s->id]);
        return $s;
    });
    // -------------------------------------------------------------------------

    // Build one big list of image paths (main image + extra images) and de-dupe
    $galleryImages = $services->flatMap(function ($s) {
        return collect([$s->image])                    // main service image (nullable)
            ->filter()
            ->merge($s->images->pluck('image_path'));  // extra images
    })->unique()->values();

    // Ratings
    $avisQ = \App\Models\Avis::where('user_artisan_id', $artisan->user_id); // ✅
    $ratingAvg   = round((clone $avisQ)->avg('note') ?? 0, 1);
    $ratingCount = (clone $avisQ)->count();
    $avis        = $avisQ->with('user')->latest()->take(2)->get();

    return view('artisans.show', compact(
        'artisan', 'services', 'galleryImages', 'ratingAvg', 'ratingCount', 'avis'
    ));
}


    public function moreAvis(Request $request, \App\Models\Artisan $artisan)
{
    $offset = (int) $request->input('offset', 0);
    $take   = 2; // same chunk size you first render

    $items = $artisan->avis()->latest()->with(['client','votes'])
              ->skip($offset)->take($take)->get();

    $html = '';
    foreach ($items as $avis) {
        $html .= view('partials.avis-item', compact('avis'))->render();
    }

    $hasMore = $artisan->avis()->count() > $offset + $items->count();

    return response()->json([
        'html'    => $html,
        'added'   => $items->count(),
        'hasMore' => $hasMore,
    ]);
}

public function storeAvis(Request $request, Artisan $artisan)
{
   $request->validate([
    'note'        => 'required|integer|min:1|max:5',
    'commentaire' => 'required|string|max:1000',
]);

   Avis::create([
    'user_artisan_id' => $artisan->user_id,           // ✅ not $artisan->id
    'user_client_id'  => $request->user()->id,
    'service_id'      => null,                        // ✅ artisan-level review
    'note'            => (int) $request->note,
    'commentaire'     => $request->commentaire,
    'date'            => now()->toDateString(),
    'photos'          => [],                          // if JSON column; use '[]' if TEXT
]);

// Go back to the same page, open the Avis tab, and show a popup
    return back()
        ->with('avis_success', 'Merci pour votre avis !')
        ->withFragment('pane-avis');
}

public function contact(Request $request, Artisan $artisan)
{
    // validate (keep errors in the "contact" bag)
    $validator = Validator::make($request->all(), [
        'nom'       => ['required','string','max:120'],
        'email'     => ['required','email','max:150'],
        'telephone' => ['nullable','string','max:40'],   // ok to validate even if not stored
        'message'   => ['required','string','max:1000'],
    ]);
    $validator->validateWithBag('contact');
    $data = $validator->validated();

    // persist to DB (match the columns your table actually has)
    ContactMessage::create([
        'user_id' => auth()->id(),     // null if guest, fine
        'nom'     => $data['nom'],
        'email'   => $data['email'],
        'message' => $data['message'],
        // 'telephone' => $data['telephone'] ?? null, // ← only if you add this column
        // 'artisan_id' => $artisan->id,               // ← only if you add this column
    ]);

    return back()
        ->with('contact_success', "Votre message a bien été envoyé. L’artisan vous répondra bientôt.")
        ->withFragment('formulaire-contact');
}

}