<?php

// app/Http/Controllers/Artisan/SettingsController.php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    /** Page Paramètres */
    public function index()
    {
        return view('artisan.settings.index', [
            'user' => Auth::user(),
        ]);
    }

    /** Préférences de notifications (email / sms / whatsapp) */
    public function updatePreferences(Request $request)
    {
        // Les cases non cochées ne sont pas envoyées ; ->boolean() gère '1', 'on', true…
        $request->validate([
            'notify_email'    => ['nullable', 'boolean'],
            'notify_sms'      => ['nullable', 'boolean'],
            'notify_whatsapp' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $user->notify_email    = $request->boolean('notify_email');
        $user->notify_sms      = $request->boolean('notify_sms');
        $user->notify_whatsapp = $request->boolean('notify_whatsapp');
        $user->save();

        return back()->with('success_prefs', 'Préférences mises à jour.');
    }

    /** Changement de mot de passe */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => ['required', 'current_password'],
            'password'              => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
            'password_confirmation' => ['required'],
        ], [
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
        ]);

        $user = Auth::user();

        // Éviter la réutilisation du même mot de passe
        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Le nouveau mot de passe doit être différent de l’actuel.',
            ])->withInput();
        }

        // Hash explicite (même si un mutator existe, ceci reste sûr)
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success_pwd', 'Mot de passe mis à jour.');
    }
}
