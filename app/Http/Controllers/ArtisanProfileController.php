<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArtisanProfileController extends Controller
{
    /**
     * Ensure current user is an authenticated artisan
     * and return (or create) their Artisan row.
     */
    private function me(): Artisan
    {
        abort_unless(auth()->check() && auth()->user()->role === 'artisan', 403);

        return Artisan::firstOrCreate([
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Normalize a list that can arrive either as an array of strings
     * (name="services_proposes[]") or as a single textarea string with newlines.
     */
    private function normalizeLines($value): array
    {
        if (is_array($value)) {
            $lines = $value;
        } elseif (is_string($value)) {
            $lines = preg_split('/\r\n|\r|\n/', $value);
        } else {
            $lines = [];
        }

        // trim, remove empties, reindex
        return array_values(array_filter(array_map('trim', $lines), fn ($v) => $v !== ''));
    }

    public function edit()
    {
        $artisan = $this->me();
        $user    = Auth::user();

        // ⇒ on utilise la vue profil artisan
        return view('artisan.profile.edit', compact('artisan', 'user'));
    }

    public function update(Request $request)
    {
        $artisan = $this->me();
        $user    = Auth::user();

        $data = $request->validate([
            // ---- USERS
            'nom'               => ['nullable','string','max:100'],
            'prenom'            => ['nullable','string','max:100'],
            'telephone'         => ['nullable','string','max:30'],
            'zone_intervention' => ['nullable','string','max:150'],
            'photo'             => ['nullable','image','max:4096'], // avatar

            // ---- ARTISANS
            'category'          => ['nullable','string','max:150'],
            'ville'             => ['nullable','string','max:120'],
            'address'           => ['nullable','string','max:255'],
            'company_name'      => ['nullable','string','max:255'],
            'price_min'         => ['nullable','numeric','min:0'],
            'price_max'         => ['nullable','numeric','gte:price_min'],
            'description'       => ['nullable','string'],
            // array[] ou textarea string
            'services_proposes' => ['nullable'],
            'perimetre'         => ['nullable'],
            'image'             => ['nullable','image','max:6144'], // couverture artisan
        ]);

        // ---------- USERS : mise à jour & avatar ----------
        $user->nom               = $data['nom']               ?? $user->nom;
        $user->prenom            = $data['prenom']            ?? $user->prenom;
        $user->telephone         = $data['telephone']         ?? $user->telephone;
        $user->zone_intervention = $data['zone_intervention'] ?? $user->zone_intervention;

        if ($request->hasFile('photo')) {
            if (!empty($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('profiles', 'public');
        }
        $user->save();

        // ---------- ARTISAN : normalisation listes + mise à jour ----------
        $services = $this->normalizeLines($data['services_proposes'] ?? []);
        $perimetre = $this->normalizeLines($data['perimetre'] ?? []);

        $artisan->category     = $data['category']     ?? $artisan->category;
        $artisan->ville        = $data['ville']        ?? $artisan->ville;
        $artisan->address      = $data['address']      ?? $artisan->address;
        $artisan->company_name = $data['company_name'] ?? $artisan->company_name;
        $artisan->price_min    = $data['price_min']    ?? $artisan->price_min;
        $artisan->price_max    = $data['price_max']    ?? $artisan->price_max;
        $artisan->description  = $data['description']  ?? $artisan->description;
        $artisan->services_proposes = $services;  // si colonne JSON/MySQL text -> ok (Eloquent cast conseillé)
        $artisan->perimetre         = $perimetre;

        // couverture artisan
        if ($request->hasFile('image')) {
            if (!empty($artisan->image)) {
                Storage::disk('public')->delete($artisan->image);
            }
            $artisan->image = $request->file('image')->store('artisans', 'public');
        }

        $artisan->save();

        // Redirection simple vers le formulaire avec flash
        return back()->with('success', 'Profil mis à jour !');
    }
}
