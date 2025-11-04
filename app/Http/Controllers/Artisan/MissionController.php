<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon; // ✅ ajouté pour les timestamps

class MissionController extends Controller
{
    /**
     * Liste des missions de l’artisan connecté (filtrable).
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $q = Mission::with(['client', 'service'])
            ->where('artisan_id', $userId);

        // filtres optionnels
        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }
        if ($search = $request->query('q')) {
            $q->where(function ($qq) use ($search) {
                $qq->where('title', 'like', "%{$search}%")
                   ->orWhere('description', 'like', "%{$search}%")
                   ->orWhere('city', 'like', "%{$search}%")
                   ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // tri simple (par défaut: created_at desc)
        $sort = $request->query('sort', '-created_at');
        $dir  = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $col  = ltrim($sort, '-');
        if (!in_array($col, ['created_at','scheduled_at','due_at','priority','status'])) {
            $col = 'created_at';
        }
        $q->orderBy($col, $dir);

        $missions = $q->paginate(12)->withQueryString();

        return view('artisan.missions.index', [
            'missions'     => $missions,
            'filterStatus' => $status,
            'search'       => $search,
            'sort'         => $sort,
            'STATUSES'     => Mission::STATUSES,
        ]);
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        // ⚙ Fournir prenom/nom/email pour que l'accessor $user->name fonctionne
        $clients = User::clients()
            ->orderBy('prenom')
            ->orderBy('nom')
            ->get(['id','prenom','nom','email']);

        // ✅ Corrige l’erreur "unknown column: title" → alias depuis titre
        $services = Service::query()
            ->select('id', DB::raw('titre as title'))
            ->orderBy('titre')
            ->get();

        return view('artisan.missions.create', [
            'clients'  => $clients,
            'services' => $services,
            'STATUSES' => Mission::STATUSES,
            'PRIORITY' => Mission::PRIORITY,
        ]);
    }

    /**
     * Création en base.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id'    => ['nullable','exists:users,id'],
            'service_id'   => ['nullable','exists:services,id'],
            'title'        => ['required','string','max:180'],
            'description'  => ['nullable','string'],
            'status'       => ['nullable','in:'.implode(',', Mission::STATUSES)],
            'priority'     => ['nullable','in:'.implode(',', Mission::PRIORITY)],
            'scheduled_at' => ['nullable','date'],
            'due_at'       => ['nullable','date','after_or_equal:scheduled_at'],
            'city'         => ['nullable','string','max:80'],
            'address'      => ['nullable','string','max:255'],
            'lat'          => ['nullable','numeric'],
            'lng'          => ['nullable','numeric'],
            'price_quote'  => ['nullable','integer','min:0'],
            'currency'     => ['nullable','string','size:3'],
        ]);

        $data = $request->only([
            'client_id','service_id','title','description','status','priority',
            'scheduled_at','due_at','city','address','lat','lng','price_quote','currency',
        ]);

        $data['artisan_id'] = Auth::id();
        $data['status']     = $data['status']   ?? 'pending';
        $data['priority']   = $data['priority'] ?? 'normal';
        $data['currency']   = $data['currency'] ?? 'MAD';

        $mission = Mission::create($data);

        return redirect()
            ->route('artisan.missions.show', $mission)
            ->with('ok', 'Mission créée avec succès.');
    }

    /**
     * Détail d’une mission (artisan propriétaire).
     */
    public function show(Mission $mission)
    {
        $this->ensureOwned($mission);

        $mission->load(['client','service']);

        return view('artisan.missions.show', compact('mission'));
    }

    /**
     * Formulaire d’édition.
     */
    public function edit(Mission $mission)
    {
        $this->ensureOwned($mission);

        // ⚙ Idem ici pour l’édition
        $clients = User::clients()
            ->orderBy('prenom')
            ->orderBy('nom')
            ->get(['id','prenom','nom','email']);

        $services = Service::query()
            ->select('id', DB::raw('titre as title'))
            ->orderBy('titre')
            ->get();

        return view('artisan.missions.edit', [
            'mission'  => $mission,
            'clients'  => $clients,
            'services' => $services,
            'STATUSES' => Mission::STATUSES,
            'PRIORITY' => Mission::PRIORITY,
        ]);
    }

    /**
     * Mise à jour.
     */
    public function update(Request $request, Mission $mission)
    {
        $this->ensureOwned($mission);

        $request->validate([
            'client_id'    => ['nullable','exists:users,id'],
            'service_id'   => ['nullable','exists:services,id'],
            'title'        => ['required','string','max:180'],
            'description'  => ['nullable','string'],
            'status'       => ['required','in:'.implode(',', Mission::STATUSES)],
            'priority'     => ['required','in:'.implode(',', Mission::PRIORITY)],
            'scheduled_at' => ['nullable','date'],
            'starts_at'    => ['nullable','date'],
            'due_at'       => ['nullable','date','after_or_equal:scheduled_at'],
            'completed_at' => ['nullable','date','after_or_equal:starts_at'],
            'city'         => ['nullable','string','max:80'],
            'address'      => ['nullable','string','max:255'],
            'lat'          => ['nullable','numeric'],
            'lng'          => ['nullable','numeric'],
            'price_quote'  => ['nullable','integer','min:0'],
            'price_final'  => ['nullable','integer','min:0'],
            'currency'     => ['nullable','string','size:3'],
        ]);

        $mission->update($request->only([
            'client_id','service_id','title','description','status','priority',
            'scheduled_at','starts_at','due_at','completed_at',
            'city','address','lat','lng',
            'price_quote','price_final','currency',
            'meta',
        ]));

        return redirect()
            ->route('artisan.missions.show', $mission)
            ->with('ok', 'Mission mise à jour.');
    }

    /**
     * Suppression (soft delete).
     */
    public function destroy(Mission $mission)
    {
        $this->ensureOwned($mission);

        $mission->delete();

        return redirect()
            ->route('artisan.missions.index')
            ->with('ok', 'Mission supprimée.');
    }

    /**
     * ✅ Action rapide : démarrer la mission.
     * - passe le statut à in_progress
     * - renseigne starts_at si vide
     */
    public function start(Mission $mission)
    {
        $this->ensureOwned($mission);

        // on autorise le start depuis pending / scheduled
        if (!in_array($mission->status, ['pending', 'scheduled', 'in_progress'])) {
            return back()->with('ko', 'Cette mission ne peut pas être démarrée.');
        }

        $mission->update([
            'status'    => 'in_progress',
            'starts_at' => $mission->starts_at ?: Carbon::now(),
        ]);

        return back()->with('ok', 'Mission démarrée.');
    }

    /**
     * ✅ Action rapide : marquer comme terminée.
     * - passe le statut à completed
     * - renseigne completed_at si vide (et starts_at si tout était vide)
     */
    public function complete(Mission $mission)
    {
        $this->ensureOwned($mission);

        if ($mission->status === 'completed') {
            return back()->with('ok', 'Cette mission est déjà terminée.');
        }

        // si jamais starts_at est vide, on le pose pour garder une cohérence
        $updates = [
            'status'       => 'completed',
            'completed_at' => $mission->completed_at ?: Carbon::now(),
        ];

        if (!$mission->starts_at) {
            $updates['starts_at'] = Carbon::now();
        }

        $mission->update($updates);

        return back()->with('ok', 'Mission marquée comme terminée.');
    }

    /**
     * Sécurise l’accès : l’artisan connecté doit être propriétaire de la mission.
     */
    protected function ensureOwned(Mission $mission): void
    {
        abort_if($mission->artisan_id !== Auth::id(),403);
}
}