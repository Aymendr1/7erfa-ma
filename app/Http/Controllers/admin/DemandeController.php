<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Notifications\DemandeCreated;

class DemandeController extends Controller
{
    /**
     * Liste + filtres
     */
    public function index(Request $request)
    {
        $q         = trim((string) $request->get('q', ''));
        $clientId  = $request->integer('client');
        $artisanId = $request->integer('artisan');
        $statusCol = Schema::hasColumn('demandes', 'status');
        $s         = $statusCol ? trim((string) $request->get('s', '')) : null;

        $allowedStatuses = [
            'nouvelle' => 'Nouvelle',
            'en_cours' => 'En cours',
            'terminee' => 'Terminée',
            'annulee'  => 'Annulée',
        ];

        $demandes = Demande::query()
            ->with([
                // ⚠️ sélectionner uniquement les colonnes existantes dans users
                'client:id,prenom,nom,email',
                'artisan:id,prenom,nom,email',
            ])
            ->when($clientId,  fn ($qb) => $qb->where('user_id', $clientId))
            ->when($artisanId, fn ($qb) => $qb->where('artisan_id', $artisanId))
            ->when($statusCol && $s !== '' && array_key_exists($s, $allowedStatuses),
                fn ($qb) => $qb->where('status', $s)
            )
            ->when($q !== '', function ($qb) use ($q, $statusCol) {
                $qb->where(function ($w) use ($q, $statusCol) {
                        $w->where('service', 'like', "%{$q}%")
                          ->orWhere('description', 'like', "%{$q}%");

                        if ($statusCol) {
                            $w->orWhere('status', 'like', "%{$q}%");
                        }
                    })
                    ->orWhereHas('client', function ($uq) use ($q) {
                        $uq->where('prenom', 'like', "%{$q}%")
                           ->orWhere('nom', 'like', "%{$q}%")
                           ->orWhere('email', 'like', "%{$q}%");
                    })
                    ->orWhereHas('artisan', function ($aq) use ($q) {
                        $aq->where('prenom', 'like', "%{$q}%")
                           ->orWhere('nom', 'like', "%{$q}%")
                           ->orWhere('email', 'like', "%{$q}%");
                    });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Petits compteurs (si la colonne status existe)
        $stats = [
            'total'     => Demande::count(),
            'nouvelles' => $statusCol ? Demande::where('status', 'nouvelle')->count() : 0,
            'en_cours'  => $statusCol ? Demande::where('status', 'en_cours')->count()  : 0,
            'terminees' => $statusCol ? Demande::where('status', 'terminee')->count()  : 0,
            'annulees'  => $statusCol ? Demande::where('status', 'annulee')->count()   : 0,
        ];

        return view('admin.demandes.index', [
            'demandes'      => $demandes,
            'q'             => $q,
            'clientId'      => $clientId,
            'artisanId'     => $artisanId,
            'statusCol'     => $statusCol,
            'statusOptions' => $allowedStatuses,
            's'             => $s,
            'stats'         => $stats,
        ]);
    }

    /**
     * (Optionnel) Formulaire de création
     */
    public function create()
    {
        return view('admin.demandes.create');
    }

    /**
     * Création manuelle
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'service'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'user_id'     => ['nullable', 'integer', 'exists:users,id'],   // client
            'artisan_id'  => ['nullable', 'integer', 'exists:users,id'],   // artisan
            'status'      => ['nullable', 'in:nouvelle,en_cours,terminee,annulee'],
        ]);

        $data['user_id'] = $data['user_id'] ?? Auth::id();
        $data['status']  = $data['status']  ?? 'nouvelle';

        $demande = Demande::create($data)->load(['client','artisan']);

        // Notification simple aux admins (si classe disponible)
        $who = $demande->client
            ? trim(($demande->client->prenom ?? '') . ' ' . ($demande->client->nom ?? ''))
            : 'un utilisateur';

        $message = 'Nouvelle demande: "' . ($demande->service ?? 'Service') . '" par ' . ($who ?: 'inconnu');

        $admins = collect();
        if (Schema::hasColumn('users', 'role')) {
            $admins = User::where('role', 'admin')->get();
        } elseif (Schema::hasColumn('users', 'is_admin')) {
            $admins = User::where('is_admin', 1)->get();
        }

        if ($admins->isNotEmpty() && class_exists(DemandeCreated::class)) {
            Notification::send($admins, new DemandeCreated($message));
        }

        return redirect()->route('admin.demandes.index')
            ->with('success', 'Demande créée avec succès.');
    }

    /**
     * Détail
     */
    public function show(Demande $demande)
    {
        // Charger uniquement les colonnes qui existent dans users
        $demande->load([
            'client:id,prenom,nom,email,telephone',
            'artisan:id,prenom,nom,email,telephone',
            // si un jour tu as service_id -> 'service:id,titre'
        ]);

        // Variables utilisées par la blade
        $statusCol = Schema::hasColumn('demandes', 'status');
        $cityCol   = Schema::hasColumn('demandes', 'ville'); // probablement false
        $userFk    = 'user_id';
        $serviceFk = Schema::hasColumn('demandes', 'service_id') ? 'service_id' : null;

        // Dictionnaires éventuels pour affichage via IDs (facultatif)
        $userById    = [];
        $serviceById = [];

        if ($userFk) {
            $ids = collect([$demande->{$userFk}, $demande->artisan_id])
                ->filter()->unique()->values();
            if ($ids->isNotEmpty()) {
                // name = "prenom nom" (évite la colonne 'phone' ou 'ville' inexistante)
                $userById = DB::table('users')
                    ->whereIn('id', $ids)
                    ->selectRaw('id, CONCAT(TRIM(COALESCE(prenom,"")), " ", TRIM(COALESCE(nom,""))) AS name')
                    ->pluck('name', 'id')
                    ->toArray();
            }
        }

        if ($serviceFk && $demande->{$serviceFk}) {
            $serviceById = DB::table('services')
                ->where('id', $demande->{$serviceFk})
                ->pluck('titre', 'id')
                ->toArray();
        }

        return view('admin.demandes.show', [
            'demande'     => $demande,
            'statusCol'   => $statusCol,
            'cityCol'     => $cityCol,
            'userFk'      => $userFk,
            'serviceFk'   => $serviceFk,
            'userById'    => $userById,
            'serviceById' => $serviceById,
        ]);
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, Demande $demande)
    {
        $data = $request->validate([
            'status'      => ['nullable', 'in:nouvelle,en_cours,terminee,annulee'],
            'artisan_id'  => ['nullable', 'integer', 'exists:users,id'],
            'service'     => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $demande->update(array_filter($data, fn ($v) => $v !== null));

        return back()->with('success', 'Demande mise à jour.');
    }

    /**
     * Suppression
     */
    public function destroy(Demande $demande)
    {
        $user = Auth::user();

        $isAdmin = $user && (
            (Schema::hasColumn('users', 'role')     && $user->role === 'admin') ||
            (Schema::hasColumn('users', 'is_admin') && (int) $user->is_admin === 1)
        );

        if (!$isAdmin) {
            abort(403, 'Action non autorisée.');
        }

        $demande->delete();

        return back()->with('success', 'Demande supprimée.');
    }
}
