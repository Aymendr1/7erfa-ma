<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affiche la page de login (ou redirige si déjà connecté).
     */
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            $role = Auth::user()->role ?? null;

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'artisan') {
                return redirect()->route('artisan.dashboard');
            }

            // fallback: autres rôles ou simple user
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Traite la tentative de connexion + redirige selon le rôle.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            Log::info('User found. Email: ' . $user->email);

            if (Hash::check($credentials['password'], $user->password)) {
                Log::info('Password match!');
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                $role = $user->role ?? null;

                if ($role === 'admin') {
                    return redirect()->intended(route('admin.dashboard'));
                }

                if ($role === 'artisan') {
                    return redirect()->intended(route('artisan.dashboard'));
                }

                // fallback: autres rôles ou simple user
                return redirect()->intended(route('home'));
            }

            Log::warning('Password does NOT match for: ' . $credentials['email']);
        } else {
            Log::warning('No user found with email: ' . $credentials['email']);
        }

        return back()->withErrors([
            'email' => 'Les informations fournies sont incorrectes.',
        ]);
    }

    /**
     * Déconnecte l'utilisateur.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
