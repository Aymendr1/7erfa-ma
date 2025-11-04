<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Demande;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Basic filtering (optional)
        $status = $request->string('status')->toString(); // e.g. 'nouvelle','en_cours','terminee'
        $q      = $request->string('q')->toString();

        $jobs = Demande::query()
            ->when(method_exists(Demande::class, 'scopeForArtisan'), function ($q2) use ($user) {
                // If you have a local scope like: scopeForArtisan($q,$userId)
                return $q2->forArtisan($user->id);
            }, function ($q2) use ($user) {
                // Fallback: assumes a column artisan_id on demandes
                return $q2->where('artisan_id', $user->id);
            })
            ->when($status !== '', fn($q2) => $q2->where('status', $status))
            ->when($q !== '', function ($q2) use ($q) {
                $q2->where(function ($sub) use ($q) {
                    $sub->where('service', 'like', "%{$q}%")
                        ->orWhere('ville', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('artisan.jobs.index', [
            'jobs'   => $jobs,
            'status' => $status,
            'q'      => $q,
        ]);
    }
}
