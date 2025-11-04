<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceImage;
use App\Models\Category;
use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

// 🔔 Notifications admins
use Illuminate\Support\Facades\Notification;
use App\Notifications\UserEventNotification;
use App\Models\User;

class ServiceController extends Controller
{
    /** Liste + filtres (q, category, price_min/max, sort) + quota info */
    public function index(Request $request)
    {
        $userId  = (int) Auth::id();
        $artisan = Artisan::select('id','user_id')->where('user_id', $userId)->first();

        $q    = trim((string) $request->get('q', ''));
        $cat  = $request->get('category');
        $pmin = $request->get('price_min');
        $pmax = $request->get('price_max');
        $sort = $request->get('sort', 'recent');

        $services = Service::query()
            ->withCount('images')
            ->when($artisan, fn($qb) => $qb->where('artisan_id', $artisan->id))
            ->when($q !== '', fn($qb) => $qb->where(fn($w) =>
                $w->where('titre','like',"%{$q}%")
                  ->orWhere('description','like',"%{$q}%")
            ))
            ->when($cat, fn($qb) => $qb->where('category_id', (int) $cat))
            ->when(is_numeric($pmin), fn($qb) => $qb->where('prix', '>=', (float) $pmin))
            ->when(is_numeric($pmax), fn($qb) => $qb->where('prix', '<=', (float) $pmax));

        switch ($sort) {
            case 'price_asc':  $services->orderBy('prix'); break;
            case 'price_desc': $services->orderByDesc('prix'); break;
            default:           $services->latest('id'); break; // recent
        }

        // ➕ Quota + compteur pour l’UI
        $quota        = $this->currentQuota(); // null => illimité (Pro/Premium actifs)
        $currentCount = $artisan ? Service::where('artisan_id', $artisan->id)->count() : 0;

        return view('artisan.services.index', [
            'services'     => $services->paginate(12)->withQueryString(),
            'categories'   => Category::select('id','nom')->orderBy('nom')->get(),
            'filters'      => compact('q','cat','pmin','pmax','sort'),
            'quota'        => $quota,
            'currentCount' => $currentCount,
        ]);
    }

    /** Formulaire création (bloque si limite atteinte) */
    public function create()
    {
        $user   = Auth::user();
        $quota  = $this->currentQuota(); // null => illimité
        $aId    = optional($user->artisanProfile)->id;
        $count  = $aId ? Service::where('artisan_id', $aId)->count() : 0;

        if ($quota !== null && $count >= $quota) {
            return redirect()
                ->route('artisan.plan.index')
                ->with('error', "Limite atteinte : vous pouvez créer jusqu'à {$quota} services avec l’offre gratuite. Passez à Pro/Premium pour lever la limite.");
        }

        return view('artisan.services.form', [
            'service'    => new Service(),
            'categories' => Category::select('id','nom')->orderBy('nom')->get(),
            'mode'       => 'create',
        ]);
    }

    /** Enregistrer (re-vérifie la limite avant insert) + 🔔 notifier admins */
    public function store(Request $request)
    {
        $user    = Auth::user();
        $quota   = $this->currentQuota(); // null => illimité
        $artisan = Artisan::select('id','user_id')->where('user_id', (int) $user->id)->firstOrFail();
        $count   = Service::where('artisan_id', $artisan->id)->count();

        if ($quota !== null && $count >= $quota) {
            return redirect()
                ->route('artisan.services.index')
                ->with('error', "Limite atteinte : vous pouvez créer jusqu'à {$quota} services avec l’offre gratuite. Passez à Pro/Premium pour lever la limite.");
        }

        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'prix'        => 'nullable|numeric|min:0',
            'category_id' => 'nullable|integer|exists:categories,id',
            'image'       => 'nullable|image|max:4096',
            'gallery'     => 'nullable|array',
            'gallery.*'   => 'nullable|image|max:4096',
        ]);

        $createdService = DB::transaction(function () use ($request, $artisan) {
            $service = new Service();
            $service->artisan_id  = $artisan->id; // artisans.id
            $service->category_id = $request->integer('category_id') ?: null;
            $service->titre       = (string) $request->input('titre');
            $service->description = (string) $request->input('description');
            $service->prix        = $request->filled('prix') ? (float) $request->input('prix') : null;

            // Image principale
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $service->image = $request->file('image')->store('services', 'public');
            }

            $service->save();

            // Galerie (images valides seulement)
            if ($request->hasFile('gallery')) {
                $files = array_filter((array) $request->file('gallery'), fn($f) => $f && $f->isValid());
                foreach ($files as $file) {
                    $path = $file->store('services', 'public');
                    if ($path) {
                        ServiceImage::create([
                            'service_id' => $service->id,
                            'image_path' => $path,
                        ]);
                    }
                }
            }

            return $service;
        });

        // 🔔 Notifier les admins (après succès)
        if ($createdService) {
            $by   = Auth::user()?->name ?? 'Artisan';
            $text = "Nouvelle offre publiée par {$by} : « {$createdService->titre} »";
            $url  = route('admin.services.index');

            $admins = User::query()->where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new UserEventNotification($text, $url));
            }
        }

        return redirect()->route('artisan.services.create')->with('success', 'Service créé.');
    }

    /** Formulaire édition */
    public function edit(Service $service)
    {
        $this->authorizeOwnership($service);

        $service->load('images:id,service_id,image_path');

        return view('artisan.services.form', [
            'service'    => $service,
            'categories' => Category::select('id','nom')->orderBy('nom')->get(),
            'mode'       => 'edit',
        ]);
    }

    /** Mettre à jour + 🔔 notifier admins */
    public function update(Request $request, Service $service)
    {
        $this->authorizeOwnership($service);

        $request->validate([
            'titre'           => 'required|string|max:255',
            'description'     => 'nullable|string|max:5000',
            'prix'            => 'nullable|numeric|min:0',
            'category_id'     => 'nullable|integer|exists:categories,id',
            'image'           => 'nullable|image|max:4096',
            'gallery'         => 'nullable|array',
            'gallery.*'       => 'nullable|image|max:4096',
            'delete_images'   => 'array',
            'delete_images.*' => 'integer',
        ]);

        $updatedService = DB::transaction(function () use ($request, $service) {
            $service->category_id = $request->integer('category_id') ?: null;
            $service->titre       = (string) $request->input('titre');
            $service->description = (string) $request->input('description');
            $service->prix        = $request->filled('prix') ? (float) $request->input('prix') : null;

            // Remplacer l’image principale si upload
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if (!empty($service->image)) {
                    Storage::disk('public')->delete($service->image);
                }
                $service->image = $request->file('image')->store('services', 'public');
            }

            $service->save();

            // Suppression d’images cochées
            if ($ids = $request->input('delete_images', [])) {
                $images = ServiceImage::where('service_id', $service->id)
                    ->whereIn('id', $ids)->get();
                foreach ($images as $img) {
                    if (!empty($img->image_path)) {
                        Storage::disk('public')->delete($img->image_path);
                    }
                    $img->delete();
                }
            }

            // Ajout d’images valides (galerie)
            if ($request->hasFile('gallery')) {
                $files = array_filter((array) $request->file('gallery'), fn($f) => $f && $f->isValid());
                foreach ($files as $file) {
                    $path = $file->store('services', 'public');
                    if ($path) {
                        ServiceImage::create([
                            'service_id' => $service->id,
                            'image_path' => $path,
                        ]);
                    }
                }
            }

            return $service;
        });

        // 🔔 Notifier les admins (après succès)
        if ($updatedService) {
            $by   = Auth::user()?->name ?? 'Artisan';
            $text = "{$by} a mis à jour l’offre « {$updatedService->titre} »";
            $url  = route('admin.services.index');

            $admins = User::query()->where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new UserEventNotification($text, $url));
            }
        }

        return back()->with('success', 'Service mis à jour.');
    }

    /** Supprimer + 🔔 notifier admins */
    public function destroy(Service $service)
    {
        $this->authorizeOwnership($service);

        // On garde le titre avant suppression pour le message
        $titre = $service->titre;

        DB::transaction(function () use ($service) {
            foreach ($service->images as $img) {
                if (!empty($img->image_path)) {
                    Storage::disk('public')->delete($img->image_path);
                }
                $img->delete();
            }

            if (!empty($service->image)) {
                Storage::disk('public')->delete($service->image);
            }

            $service->delete();
        });

        // 🔔 Notifier les admins (après succès)
        $by   = Auth::user()?->name ?? 'Artisan';
        $text = "{$by} a supprimé l’offre « {$titre} »";
        $url  = route('admin.services.index');

        $admins = User::query()->where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new UserEventNotification($text, $url));
        }

        return redirect()->route('artisan.services.index')->with('success', 'Service supprimé.');
    }

    /** Vérifie que le service appartient à l’artisan connecté */
    private function authorizeOwnership(Service $service): void
    {
        $userId  = (int) Auth::id();
        $artisan = Artisan::select('id')->where('user_id', $userId)->first();

        abort_unless($artisan && (int)$service->artisan_id === (int)$artisan->id, 403);
    }

    /* ====================== Quota helpers ====================== */

    /** true si l’utilisateur a un plan actif (global ou spécifique) */
    private function hasActivePlan(?string $plan = null): bool
    {
        $u = Auth::user();
        if (!$u || empty($u->plan)) return false;

        // plan expiré ?
        $exp = $u->plan_expires_at ? \Illuminate\Support\Carbon::parse($u->plan_expires_at) : null;
        if ($exp && now()->greaterThan($exp)) return false;

        return $plan ? $u->plan === $plan : true;
    }

    /** null = illimité, sinon valeur du quota (ex: 3) */
    private function currentQuota(): ?int
    {
        if ($this->hasActivePlan('pro') || $this->hasActivePlan('premium')) {
            return null; // illimité
        }
        return 3; // offre gratuite
}
}