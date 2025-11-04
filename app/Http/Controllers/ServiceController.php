<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\ServiceLike;
use App\Models\Demande; // ✅ créer les demandes
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;   // ✅ id utilisateur courant
use Illuminate\Support\Facades\Schema; // ✅ tester colonnes
use Illuminate\Support\Str;            // ✅ pour l’URL photo auteur
use Illuminate\Support\Facades\Log;

// 🔔 Notifs (AJOUTS)
use App\Models\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SimpleNotification;

class ServiceController extends Controller
{
    /** List with search, filters (category/city/budget), sorting & pagination */
    public function index(Request $request)
{
    // Query params
    $q         = trim((string) $request->input('q', ''));
    $category  = $request->input('category');
    $city      = trim((string) $request->input('city'));
    $sort      = $request->input('sort', 'popular');
    $dateKey   = trim((string) $request->input('date', ''));
    $budgetKey = trim((string) $request->input('budget', ''));
    $onlyReco  = $request->boolean('recommended'); // ✅ NEW

    // Legacy ?service=… -> category_id
    if (!$category) {
        $serviceName = trim((string) $request->input('service', ''));
        if ($serviceName !== '') {
            $category = Category::where('nom', 'like', '%'.$serviceName.'%')->value('id');
        }
    }

    // Budget -> min/max
    $minPrice = $request->input('min_price');
    $maxPrice = $request->input('max_price');
    if (!is_numeric($minPrice) && !is_numeric($maxPrice) && $budgetKey !== '') {
        switch ($budgetKey) {
            case 'lt200':    $maxPrice = 200; break;
            case '200-500':  $minPrice = 200; $maxPrice = 500; break;
            case '500-1000': $minPrice = 500; $maxPrice = 1000; break;
            case 'gt1000':   $minPrice = 1000; break;
        }
    }

    $services = Service::query()
        ->with([
            'images:id,service_id,image_path',
            'category:id,nom',
            'artisan:id,user_id,image,ville',
            'artisan.user:id,nom,prenom,email,telephone,zone_intervention,photo,plan,plan_expires_at',
            'avis:id,service_id,note',
        ])
        ->withCount('avis')
        ->withAvg('avis', 'note')

        // keyword
        ->when($q !== '', fn($qb) => $qb->where(function ($w) use ($q) {
            $w->where('titre', 'like', "%{$q}%")
              ->orWhere('description', 'like', "%{$q}%");
        }))

        // category by id
        ->when(!empty($category), fn($qb) => $qb->where('category_id', (int) $category))

        // city = dernière partie après la virgule
        ->when($city !== '', function ($qb) use ($city) {
            $norm = mb_strtolower(trim($city));
            $qb->where(function ($w) use ($norm) {
                $w->whereHas('artisan', function ($a) use ($norm) {
                      $a->whereRaw("LOWER(TRIM(SUBSTRING_INDEX(ville, ',', -1))) = ?", [$norm]);
                  })
                  ->orWhereHas('artisan.user', function ($u) use ($norm) {
                      $u->whereRaw("LOWER(TRIM(SUBSTRING_INDEX(zone_intervention, ',', -1))) = ?", [$norm]);
                  });
            });
        })

        // budget
        ->when(is_numeric($minPrice), fn($qb) => $qb->where('prix', '>=', (float) $minPrice))
        ->when(is_numeric($maxPrice), fn($qb) => $qb->where('prix', '<=', (float) $maxPrice))

        // date filter
        ->when($dateKey !== '', function ($qb) use ($dateKey) {
            if ($dateKey === 'today') {
                $qb->whereDate('created_at', today());
            } elseif ($dateKey === 'week') {
                $qb->where('created_at', '>=', now()->startOfWeek());
            } elseif ($dateKey === 'month') {
                $qb->where('created_at', '>=', now()->startOfMonth());
            }
        })

        // ✅ NEW: filter to only "Recommended" (premium active + avg(note) >= 4)
        ->when($onlyReco, function ($qb) {
            $qb->whereHas('artisan.user', function ($q) {
                    $q->where('plan', 'premium')
                      ->where(function ($q) {
                          $q->whereNull('plan_expires_at')
                            ->orWhere('plan_expires_at', '>', now());
                      });
                })
               ->whereIn('services.id', function ($q) {
                    $q->from('avis')
                      ->select('service_id')
                      ->groupBy('service_id')
                      ->havingRaw('AVG(note) >= 4');
               });
        });

    // Sorting
    switch ($sort) {
        case 'recent':     $services->orderByDesc('created_at'); break;
        case 'price_asc':  $services->orderBy('prix', 'asc');    break;
        case 'price_desc': $services->orderBy('prix', 'desc');   break;
        case 'rating':     $services->orderByDesc('avis_avg_note')->orderByDesc('avis_count'); break;
        case 'rating_asc': $services->orderBy('avis_avg_note', 'asc')->orderBy('avis_count', 'asc'); break;
        default:           $services->orderByDesc('avis_count')->orderByDesc('avis_avg_note')->orderByDesc('created_at'); break;
    }

    $services = $services->paginate(9)->withQueryString();

    $userId  = auth()->id();
    $pageIds = $services->getCollection()->pluck('id');

    // likes count pour les services de la page
    $likeCounts = ServiceLike::whereIn('service_id', $pageIds)
        ->selectRaw('service_id, COUNT(*) as c')
        ->groupBy('service_id')
        ->pluck('c', 'service_id')
        ->all();

    // set des services likés par l'utilisateur courant
    $likedSet = [];
    if ($userId) {
        $likedSet = ServiceLike::where('user_id', $userId)
            ->whereIn('service_id', $pageIds)
            ->pluck('service_id')
            ->all();
        $likedSet = array_fill_keys($likedSet, true);
    }

    // Normalisation pour les cards (+ is_recommended)
    $services->getCollection()->transform(function ($s) use ($likeCounts, $likedSet, $userId) {
        $artisan = $s->artisan;
        $user    = optional($artisan)->user;

        $ville = trim((string)(
            ($artisan->ville ?? '') !== '' ? $artisan->ville :
            (($user->zone_intervention ?? '') !== '' ? $user->zone_intervention : '')
        ));
        if ($ville === '') $ville = 'Ville inconnue';

        $aName      = trim(($user->prenom ?? '').' '.($user->nom ?? ''));
        $ratingRaw  = (float) ($s->avis_avg_note ?? 0);
        $rating     = number_format($ratingRaw, 1);

        $allImages  = $s->images->pluck('image_path')->values();
        $main       = $s->image ?: ($allImages[0] ?? null);      // fallback to first gallery image
        $thumbs     = $s->image ? $allImages->take(2)            // show only 2 thumbs
                                : $allImages->slice(1)->take(2);
        $count      = $allImages->count() + ($s->image ? 1 : 0);

        // photo auteur : préférer user->photo sinon artisan->image (URL propre)
        $rawPhoto = $user->photo ?? $artisan->image ?? 'default.jpg';
        $rawPhoto = ltrim((string)$rawPhoto, '/');
        $authorImageUrl = \Illuminate\Support\Str::startsWith($rawPhoto, ['http://','https://','storage/','/storage/'])
            ? (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://','https://']) ? $rawPhoto : '/'.ltrim($rawPhoto,'/'))
            : asset('storage/'.$rawPhoto);

        // ✅ Recommended flag (premium & not expired & rating >= 4)
        $plan          = $user->plan ?? null;
        $expires       = $user->plan_expires_at ?? null; // string|Carbon|null
        $premiumActive = ($plan === 'premium') && (empty($expires) || strtotime((string)$expires) > time());
        $isRecommended = $premiumActive && ($ratingRaw >= 4.0);

        return [
            'id'               => $s->id,
            'title'            => $s->titre,
            'description'      => $s->description,
            'price'            => $s->prix,
            'city'             => $ville,
            'rating'           => $rating,
            'reviews_count'    => (int) $s->avis_count,
            'main_image'       => $main,
            'images'           => $thumbs,
            'photo_count'      => $count,
            'author_id'        => $artisan?->id,
            'author_name'      => $aName !== '' ? $aName : ($user->email ?? 'Artisan'),
            'author_image_url' => $authorImageUrl,
            'author_phone'     => $user->telephone ?? null,
            'likes_count'      => (int)($likeCounts[$s->id] ?? 0),
            'liked'            => $userId ? isset($likedSet[$s->id]) : false,

            // 👇 for your badge in services.blade.php
            'is_recommended'   => $isRecommended,
        ];
    });

    // dropdowns
    $categories = Category::select('id', 'nom')->orderBy('nom')->get();

    // Villes (dernière partie après la virgule)
    $cities = collect()
        ->merge(
            DB::table('artisans')
                ->whereNotNull('ville')
                ->where('ville', '!=', '')
                ->selectRaw("TRIM(SUBSTRING_INDEX(ville, ',', -1)) AS city")
                ->pluck('city')
        )
        ->merge(
            DB::table('users')
                ->join('artisans', 'artisans.user_id', '=', 'users.id')
                ->whereNotNull('users.zone_intervention')
                ->where('users.zone_intervention', '!=', '')
                ->selectRaw("TRIM(SUBSTRING_INDEX(users.zone_intervention, ',', -1)) AS city")
                ->pluck('city')
        )
        ->map(fn($v) => trim((string) $v))
        ->filter()
        ->unique()
        ->sort()
        ->values();

    return view('services', [
        'services'   => $services,
        'categories' => $categories,
        'cities'     => $cities,
    ]);
}

    /** Details + recommendations (Artisan + nested User) */
public function show($id)
{
    // ⬇ add service avg rating + load user's plan fields
    $service = Service::with([
            'images:id,service_id,image_path',
            'artisan:id,user_id,image,ville',
            'artisan.user:id,nom,prenom,photo,email,telephone,zone_intervention,plan,plan_expires_at',
            'category:id,nom',
            'avis:id,service_id,user_client_id,note,commentaire,created_at',
            'avis.client:id,nom,prenom,photo',
        ])
        ->withAvg('avis as service_rating', 'note')
        ->findOrFail($id);

    // same rule as on the homepage
    $u = optional($service->artisan)->user;
    $premiumActive = $u && $u->plan === 'premium'
        && (empty($u->plan_expires_at) || \Carbon\Carbon::parse($u->plan_expires_at)->isFuture());
    $isRecommended = $premiumActive && (float)($service->service_rating ?? 0) >= 4.0;

    // --- existing recommendations ---
    $recommandes = Service::with([
            'images:id,service_id,image_path',
            'artisan:id,user_id,image,ville',
            'artisan.user:id,nom,prenom,photo,email,zone_intervention',
            'avis:id,service_id,note',
        ])
        ->where('category_id', $service->category_id)
        ->where('id', '!=', $service->id)
        ->take(6)
        ->get();

    foreach ($recommandes as $reco) {
        $reco->image_count = $reco->images->count() + ($reco->image ? 1 : 0);
    }

    $avisFirst = $service->avis()
        ->with([
            'client:id,prenom,nom,photo',
            'votes:id,avis_id,user_id,vote',
        ])
        ->latest()
        ->take(2)
        ->get();

    // Likes
    $userId     = auth()->id();
    $likesCount = ServiceLike::where('service_id', $service->id)->count();
    $liked      = $userId
        ? ServiceLike::where('service_id', $service->id)->where('user_id', $userId)->exists()
        : false;

    // Likes sur recommandations
    $recIds = $recommandes->pluck('id');
    if ($recIds->isNotEmpty()) {
        $recCounts = ServiceLike::whereIn('service_id', $recIds)
            ->selectRaw('service_id, COUNT(*) as c')
            ->groupBy('service_id')
            ->pluck('c', 'service_id')
            ->all();

        $recLikedFlip = [];
        if ($userId) {
            $recLiked = ServiceLike::where('user_id', $userId)
                ->whereIn('service_id', $recIds)
                ->pluck('service_id')
                ->all();
            $recLikedFlip = array_fill_keys($recLiked, true);
        }

        $recommandes->transform(function ($r) use ($recCounts, $recLikedFlip) {
            $r->likes_count = (int)($recCounts[$r->id] ?? 0);
            $r->liked       = isset($recLikedFlip[$r->id]);
            return $r;
        });
    }

    return view('service_details', [
        'service'        => $service,
        'recommandes'    => $recommandes,
        'avisFirst'      => $avisFirst,
        'likesCount'     => $likesCount,
        'liked'          => $liked,
        'likedByMe'      => $liked,
        'isRecommended'  => $isRecommended, // ⬅ pass to Blade
    ]);
}

    /**
     * Handle contact form POST for a service
     * (Mapping corrigé pour que l’artisan voie la demande dans son dashboard.)
     */
    public function contact(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nom'        => 'required|string|max:255',
            'email'      => 'nullable|email|max:255',
            'telephone'  => 'nullable|string|max:30',
            'message'    => 'required|string|max:4000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator, 'contact')->withInput();
        }

        // Récupérer le owner (users.id) via artisan->user_id
        $service = Service::select('id', 'artisan_id', 'titre')
            ->with('artisan:id,user_id')
            ->findOrFail($id);

        // ✅ demandes.artisan_id doit être users.id du propriétaire
        $artisanUserId = (int) optional($service->artisan)->user_id;

        if (!$artisanUserId) {
            return back()
                ->withErrors(['global' => "Impossible d'identifier le propriétaire du service."])
                ->withInput();
        }

        // Enregistrer le message
        ContactMessage::create([
            'service_id'       => $service->id,
            'user_artisan_id'  => $artisanUserId,      // users.id (owner)
            'user_client_id'   => auth()->id(),        // peut être null si invité
            'nom'              => $request->input('nom'),
            'email'            => $request->input('email'),
            'telephone'        => $request->input('telephone'),
            'message'          => $request->input('message'),
        ]);

        // 🔧 Créer la demande pour l’artisan (et l’admin peut la voir aussi)
        $demandeData = [
            'user_id'     => Auth::id(),               // client (users.id)
            'artisan_id'  => $artisanUserId,           // propriétaire (users.id)
            'service'     => $service->titre ?? 'Service',
            'description' => $request->input('message'),
            'status'      => 'nouvelle',
        ];

        // Ajouter service_id uniquement si la colonne existe
        if (Schema::hasColumn('demandes', 'service_id')) {
            $demandeData['service_id'] = $service->id;
        }

        Demande::create($demandeData);

        // 🔔 NOTIFICATIONS (AJOUT)
        try {
            // 👉 Notifier l’artisan propriétaire
            $artisanUser = User::find($artisanUserId);
            if ($artisanUser) {
                $who  = auth()->user()?->name ?? 'Un client';
                $text = "{$who} a demandé un devis sur « {$service->titre} »";
                $url  = route('services.show', $service->id);
                $artisanUser->notify(new SimpleNotification($text, $url));
            }

            // 👉 Notifier les admins
            $admins = User::where('role', 'admin')->get();
            if ($admins->count() > 0) {
                $text = "Nouveau devis demandé pour « {$service->titre} »";
                $url  = route('admin.demandes.index');
                Notification::send($admins, new SimpleNotification($text, $url));
            }
        } catch (\Throwable $e) {
    Log::warning('Notif devis échouée: '.$e->getMessage(), [
        'service_id' => $service->id ?? null,
    ]);
}


        return back()->with('contact_success', 'Votre message a bien été envoyé. L’artisan vous répondra bientôt.');
    }

    public function toggle(Request $request, Service $service)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userId = auth()->id();

        $existing = ServiceLike::where('service_id', $service->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            ServiceLike::create([
                'service_id' => $service->id,
                'user_id'    => $userId,
            ]);
            $liked = true;
        }

        $count = ServiceLike::where('service_id', $service->id)->count();

        return response()->json([
            'liked' => $liked,
            'count' => $count,
]);
}
}