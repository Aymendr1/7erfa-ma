<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Demande;
use App\Models\Message;
use App\Models\Service;
use App\Models\User;
use App\Models\Artisan;

class DashboardController extends Controller
{
    public function index()
    {
        // ---------- KPIs ----------
        $servicesCount  = Service::count();
        $activeArtisans  = Artisan::has('services')->count(); // ← artisans with ≥1 service
        $clientsCount   = User::clients()->count();        // scope on User
        $demandesCount  = Demande::count();
        $usersCount     = User::count();
        $messagesCount  = Message::count();

        // ---------- Latest demandes (table) ----------
        $latestDemandes = Demande::with(['client', 'artisan', 'service'])
            ->latest()
            ->take(5)
            ->get();

        // ---------- Chart: demandes per month (current year) ----------
        $year = now()->year;
        $raw  = Demande::monthlyCounts($year)->pluck('total', 'month'); // [1..12 => count]

        $monthlyDemandes = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyDemandes[] = (int) ($raw[$m] ?? 0);
        }
        $monthlyLabels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];

        // ---------- Optional: preload notifications for dropdown ----------
        $notifications = Auth::check()
            ? Auth::user()->notifications()->latest()->take(10)->get()
            : collect();

        /* ---------- Activités récentes (feed) ----------
           On n’utilise plus la colonne 'name' (qui n’existe pas) :
           on construit le nom depuis prenom + nom.
        */
        $recentDemandes = Demande::with(['client', 'service:id,titre'])
            ->latest()->take(5)->get()
            ->map(function ($d) {
                $clientFull = trim(($d->client->prenom ?? '') . ' ' . ($d->client->nom ?? ''));
                if ($clientFull === '') {
                    $clientFull = $d->client->email ?? 'Un client';
                }
                $serviceTitle = $d->service->titre ?? 'un service';
                $status = $d->status ?? $d->etat ?? '—';
                return (object)[
                    'type'        => 'Demande',
                    'description' => "{$clientFull} a créé une demande pour « {$serviceTitle} » (statut : {$status})",
                    'created_at'  => $d->created_at,
                ];
            });

        $recentServices = Service::with(['artisan.user', 'category:id,nom'])
            ->latest()->take(5)->get()
            ->map(function ($s) {
                $u = optional($s->artisan)->user;
                $owner = trim(($u->prenom ?? '') . ' ' . ($u->nom ?? ''));
                if ($owner === '') {
                    $owner = $u->email ?? 'Un artisan';
                }
                $cat   = $s->category->nom ?? '—';
                return (object)[
                    'type'        => 'Service',
                    'description' => "Nouveau service « {$s->titre} » (catégorie : {$cat}) par {$owner}",
                    'created_at'  => $s->created_at,
                ];
            });

        $recentUsers = User::latest()->take(5)->get()
            ->map(function ($u) {
                $full = trim(($u->prenom ?? '') . ' ' . ($u->nom ?? ''));
                if ($full === '') {
                    $full = $u->email ?? 'Nouvel utilisateur';
                }
                $role = $u->role ?? 'utilisateur';
                return (object)[
                    'type'        => 'Inscription',
                    'description' => "{$full} s’est inscrit(e) en tant que {$role}",
                    'created_at'  => $u->created_at,
                ];
            });

        $recentActivities = collect()
            ->merge($recentDemandes)
            ->merge($recentServices)
            ->merge($recentUsers)
            ->sortByDesc('created_at')
            ->values()
            ->take(8);

        return view('admin.dashboard', [
            // KPIs
            'servicesCount'   => $servicesCount,
            'activeArtisans'  => $activeArtisans,
            'clientsCount'    => $clientsCount,
            'demandesCount'   => $demandesCount,
            'usersCount'      => $usersCount,
            'messagesCount'   => $messagesCount,

            // Lists
            'latestDemandes'   => $latestDemandes,
            'recentActivities' => $recentActivities,

            // Chart
            'monthlyLabels'   => $monthlyLabels,
            'monthlyDemandes' => $monthlyDemandes,

            // Notifications
            'notifications'   => $notifications,
   ]);
}
}