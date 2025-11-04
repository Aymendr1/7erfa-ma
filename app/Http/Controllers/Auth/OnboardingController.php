<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    private function redirectAfterLogin(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN   => route('admin.dashboard'),
            User::ROLE_ARTISAN => route('artisan.dashboard'),
            default            => route('home'),
        };
    }

    public function createSocial(Request $request)
    {
        $data = $request->session()->get('social_signup');
        if (!$data) return redirect()->route('login');

        return view('auth.complete-profile', ['prefill' => $data]);
    }

    public function storeSocial(Request $request)
    {
        $social = $request->session()->get('social_signup');
        if (!$social) return redirect()->route('login');

        $validated = $request->validate([
            'telephone' => ['required','string','max:30'],
            'role'      => ['required','in:artisan,client'],
            'prenom'    => ['nullable','string','max:100'],
            'nom'       => ['nullable','string','max:100'],
        ]);

        $user = User::create([
            'email'         => $social['email'],
            'prenom'        => $validated['prenom'] ?? ($social['prenom'] ?? ''),
            'nom'           => $validated['nom']    ?? ($social['nom'] ?? ''),
            'telephone'     => $validated['telephone'],
            'role'          => $validated['role'],
            'password'      => Str::random(40),
            'provider'      => $social['provider'],
            'provider_id'   => $social['provider_id'],
            'google_id'     => $social['provider'] === 'google'   ? $social['provider_id'] : null,
            'facebook_id'   => $social['provider'] === 'facebook' ? $social['provider_id'] : null,
            'photo'         => $social['avatar'] ?? null,
            'notify_email'  => true,
            'email_verified_at' => now(),
        ]);

        $request->session()->forget('social_signup');

        Auth::login($user, true);

        // ⬅️ Role-aware default
        return redirect()->intended($this->redirectAfterLogin($user));
    }
}
