<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class ClientController extends Controller
{
    /**
     * Liste des clients (recherche + pagination).
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $clients = User::query()
            ->when(Schema::hasColumn('users', 'role'), fn ($qb) => $qb->where('role', 'client'))
            ->when(Schema::hasColumn('users', 'type'), fn ($qb) => $qb->orWhere('type', 'client'))
            ->when(Schema::hasColumn('users', 'is_client'), fn ($qb) => $qb->orWhere('is_client', 1))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($q2) use ($q) {
                    $q2->orWhere('name', 'like', "%{$q}%")
                       ->orWhere('email', 'like', "%{$q}%");

                    foreach (['phone','tel','telephone','mobile'] as $col) {
                        if (Schema::hasColumn('users', $col)) $q2->orWhere($col, 'like', "%{$q}%");
                    }
                    foreach (['ville','city','commune','address'] as $col) {
                        if (Schema::hasColumn('users', $col)) $q2->orWhere($col, 'like', "%{$q}%");
                    }
                    if (is_numeric($q)) $q2->orWhere('id', (int)$q);
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.clients.index', [
            'clients' => $clients,
            'q'       => $q,
        ]);
    }

    /**
     * Fiche client: infos + stats + demandes.
     * - FK auto: client_id | user_id | utilisateur_id | customer_id
     * - Status auto: status | statut | state | etat | etat_demande
     */
    public function show($id)
    {
        $client = User::findOrFail($id);

        // FK detection
        $fkCol = null;
        foreach (['client_id', 'user_id', 'utilisateur_id', 'customer_id'] as $col) {
            if (Schema::hasColumn('demandes', $col)) { $fkCol = $col; break; }
        }

        $base = Demande::query();
        if ($fkCol) {
            $base->where($fkCol, $client->id);
        } else {
            // last-resort: try to match by email if present
            $matched = false;
            if (!empty($client->email)) {
                foreach (['client_email', 'email', 'contact_email'] as $col) {
                    if (Schema::hasColumn('demandes', $col)) {
                        $base->where($col, $client->email);
                        $matched = true;
                        break;
                    }
                }
            }
            if (!$matched) $base->whereRaw('1=0'); // show no demandes instead of everything
        }

        // Detect status column (optional)
        $statusCol = null;
        foreach (['status','statut','state','etat','etat_demande'] as $col) {
            if (Schema::hasColumn('demandes', $col)) { $statusCol = $col; break; }
        }

        // Stats
        $stats = [
            'total'       => (clone $base)->count(),
            'pending'     => 0,
            'in_progress' => 0,
            'done'        => 0,
        ];

        if ($statusCol) {
            $stats['pending']     = (clone $base)->whereIn($statusCol, ['pending','nouvelle','en_attente'])->count();
            $stats['in_progress'] = (clone $base)->whereIn($statusCol, ['in_progress','processing','en_cours'])->count();
            $stats['done']        = (clone $base)->whereIn($statusCol, ['done','completed','terminee','terminée'])->count();
        }

        $demandes = (clone $base)->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.clients.show', [
            'client'     => $client,
            'stats'      => $stats,
            'demandes'   => $demandes,
            'statusCol'  => $statusCol, // utile si tu veux afficher un badge conditionnel
        ]);
    }

    /**
     * Suppression d’un client (supprime avatar si présent).
     */
    public function destroy(User $client): RedirectResponse
    {
        try {
            $avatar = $client->avatar ?? $client->photo ?? null;
            if (!empty($avatar)) {
                foreach ([$avatar, 'users/'.$avatar, 'avatars/'.$avatar] as $path) {
                    try { Storage::disk('public')->delete($path); } catch (\Throwable $e) {}
                }
                $publicPath = public_path('images/'.$avatar);
                if (is_file($publicPath)) @unlink($publicPath);
            }

            $client->delete();

            return back()->with('success', 'Client supprimé avec succès.');
        } catch (QueryException $e) {
            return back()->with('error', "Impossible de supprimer ce client (données liées existantes).");
        } catch (\Throwable $e) {
            return back()->with('error', 'Une erreur est survenue lors de la suppression.');
 }
}
}