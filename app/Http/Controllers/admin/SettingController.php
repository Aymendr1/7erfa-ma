<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Valeurs par défaut pour tous les champs Settings.
     */
    private function defaults(): array
    {
        return [
            'site_name'       => '',
            'contact_email'   => '',
            'contact_phone'   => '',
            'contact_address' => '',
            'city'            => '',
            'whatsapp'        => '',
            'short_about'     => '',

            'hero_title'      => '',
            'hero_subtitle'   => '',

            'facebook_url'    => '',
            'instagram_url'   => '',
            'twitter_url'     => '',

            'logo_light'      => null,
            'logo_dark'       => null,
            'favicon'         => null,

            // alias pratique pour l’aperçu
            'logo'            => null,
        ];
    }

    /**
     * Aperçu des paramètres (singleton).
     * Vue: resources/views/admin/settings/index.blade.php
     */
    public function index()
    {
        // merge defaults + DB puis caster en objet
        $settings = (object) array_merge($this->defaults(), Setting::allCached());

        // Alias pratique pour l’aperçu du logo
        if (empty($settings->logo) && !empty($settings->logo_light)) {
            $settings->logo = $settings->logo_light;
        }

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Formulaire d’édition des paramètres.
     * Vue: resources/views/admin/settings/edit.blade.php
     */
    public function edit()
    {
        // valeurs par défaut + DB
        $values = array_merge($this->defaults(), Setting::allCached());

        // alias logo pour l’aperçu dans les vues si besoin
        if (empty($values['logo']) && !empty($values['logo_light'])) {
            $values['logo'] = $values['logo_light'];
        }

        return view('admin.settings.edit', compact('values'));
    }

    /**
     * Enregistrer les paramètres (texte + fichiers).
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name'       => ['required','string','max:120'],
            'contact_email'   => ['nullable','email','max:255'],
            'contact_phone'   => ['nullable','string','max:50'],
            'contact_address' => ['nullable','string','max:500'],
            'city'            => ['nullable','string','max:120'],
            'whatsapp'        => ['nullable','string','max:50'],
            'short_about'     => ['nullable','string','max:2000'],

            'hero_title'      => ['nullable','string','max:150'],
            'hero_subtitle'   => ['nullable','string','max:300'],

            'facebook_url'    => ['nullable','url'],
            'instagram_url'   => ['nullable','url'],
            'twitter_url'     => ['nullable','url'],

            'logo_light'      => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
            'logo_dark'       => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
            'favicon'         => ['nullable','image','mimes:png,ico','max:1024'],

            'delete_logo_light' => ['nullable','boolean'],
            'delete_logo_dark'  => ['nullable','boolean'],
            'delete_favicon'    => ['nullable','boolean'],
        ]);

        // Clés simples (texte / url / etc.)
        foreach ([
            'site_name','contact_email','contact_phone','contact_address',
            'city','whatsapp','short_about',
            'hero_title','hero_subtitle',
            'facebook_url','instagram_url','twitter_url',
        ] as $key) {
            Setting::set($key, $data[$key] ?? null);
        }

        // Uploads
        $current = Setting::allCached();
        $dir = 'settings';

        $saveUpload = function (string $key) use ($request, $current, $dir) {
            // Nouveau fichier -> upload + suppression de l'ancien
            if ($request->hasFile($key)) {
                $path = $request->file($key)->store($dir, 'public');
                if (!empty($current[$key])) {
                    try { Storage::disk('public')->delete($current[$key]); } catch (\Throwable $e) {}
                }
                Setting::set($key, $path);

                // Petit alias pratique: on expose "logo" = "logo_light" pour l’aperçu index
                if ($key === 'logo_light') {
                    Setting::set('logo', $path);
                }
            }

            // Case "supprimer"
            if ($request->boolean('delete_'.$key)) {
                if (!empty($current[$key])) {
                    try { Storage::disk('public')->delete($current[$key]); } catch (\Throwable $e) {}
                }
                Setting::set($key, null);
                if ($key === 'logo_light') {
                    Setting::set('logo', null);
                }
            }
        };

        $saveUpload('logo_light');
        $saveUpload('logo_dark');
        $saveUpload('favicon');

        // Invalider le cache si le modèle le permet
        if (method_exists(Setting::class, 'flushCache')) {
            Setting::flushCache();
        }

        return back()->with('success', 'Paramètres enregistrés.');
    }
}
