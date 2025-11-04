<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;

class ArtisanController extends Controller
{
    /**
     * Liste des artisans (recherche + pagination).
     */
    public function index(Request $request)
    {
        $q        = trim((string) $request->get('q', ''));
        $perPage  = (int) $request->integer('per_page', 15);
        $perPage  = max(5, min(100, $perPage)); // borne entre 5 et 100

        $artisans = Artisan::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($q2) use ($q) {
                    // Recherche texte sur les colonnes existantes
                    $q2->where('company_name', 'like', "%{$q}%")
                       ->orWhere('category', 'like', "%{$q}%")
                       ->orWhere('description', 'like', "%{$q}%")
                       ->orWhere('ville', 'like', "%{$q}%")
                       ->orWhere('address', 'like', "%{$q}%")
                       // champs JSON/text stockés en base
                       ->orWhere('services_proposes', 'like', "%{$q}%")
                       ->orWhere('perimetre', 'like', "%{$q}%");

                    // Si numérique, on tente id / price_min / price_max
                    if (is_numeric($q)) {
                        $q2->orWhere('id', (int) $q)
                           ->orWhere('price_min', (float) $q)
                           ->orWhere('price_max', (float) $q);
                    }
                });
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.artisans.index', [
            'artisans' => $artisans,
            'q'        => $q,
        ]);
    }

    /**
     * Suppression d’un artisan (et tentative de suppression de son image).
     */
    public function destroy(Artisan $artisan): RedirectResponse
    {
        try {
            // Suppression du fichier image s'il existe
            if (!empty($artisan->image)) {
                $candidates = [
                    $artisan->image,                 // ex: foo.jpg si stocké directement
                    'images/'.$artisan->image,      // storage/app/public/images/foo.jpg
                    'artisans/'.$artisan->image,    // storage/app/public/artisans/foo.jpg
                ];

                foreach ($candidates as $path) {
                    try { Storage::disk('public')->delete($path); } catch (\Throwable $e) {}
                }

                // Cas d'une image placée dans /public/images (hors disk public)
                $publicPath = public_path('images/'.$artisan->image);
                if (is_file($publicPath)) {
                    @unlink($publicPath);
                }
            }

            $artisan->delete();

            return back()->with('success', 'Artisan supprimé avec succès.');
        } catch (QueryException $e) {
            return back()->with('error', "Impossible de supprimer cet artisan car il est lié à d'autres données.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }
}
