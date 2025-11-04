<?php

namespace App\Http\Controllers;

// app/Http/Controllers/HomeController.php

use App\Models\Service;
use App\Models\Artisan;
use App\Models\Category;

class HomeController extends Controller
{
    // app/Http/Controllers/HomeController.php

// app/Http/Controllers/HomeController.php

public function index()
{
    $featuredServices   = Service::orderBy('id', 'asc')->take(6)->get();
    $featuredServiceIds = $featuredServices->pluck('id')->toArray();

    $categories = Category::orderBy('nom')->get(['id','nom']);

    $villes = Artisan::query()
        ->whereNotNull('ville')->where('ville','!=','')
        ->selectRaw("TRIM(SUBSTRING_INDEX(ville, ',', -1)) AS city")
        ->distinct()->orderBy('city')->pluck('city');

    // ✅ Recommended: only premium + avg(note) >= 4, not in featured, take 6
    $recommended = Service::query()
        ->withAvg('avis as service_rating', 'note')
        ->with(['artisan.user'])
        ->whereHas('artisan.user', function ($q) {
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
        })
        ->when(!empty($featuredServiceIds), fn($q) =>
            $q->whereNotIn('services.id', $featuredServiceIds)   // optional: avoid duplicates
        )
        ->orderByDesc('service_rating')
        ->orderByDesc('created_at')
        ->take(6)                                              // ⬅️ only six
        ->get();

    return view('home', compact('featuredServices','featuredServiceIds','categories','villes','recommended'));
}


}


