<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    private array $providers = ['google', 'facebook'];

    /** Decide where to send the user after login if there is no intended URL */
    private function redirectAfterLogin(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN   => route('admin.dashboard'),
            User::ROLE_ARTISAN => route('artisan.dashboard'),
            default            => route('home'),
        };
    }

    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, ['google','facebook'], true), 404);

        if ($provider === 'facebook') {
            return Socialite::driver('facebook')
                ->scopes(['email'])
                ->with(['auth_type' => 'rerequest'])
                ->redirect();
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback(Request $request, string $provider)
    {
        abort_unless(in_array($provider, $this->providers, true), 404);

        try {
            $oauth = Socialite::driver($provider)->stateless()->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['oauth' => 'Connexion annulée ou invalide. Réessayez.']);
        }

        $email = $oauth->getEmail();
        if (!$email) {
            return redirect()->route('login')
                ->withErrors(['oauth' => 'Votre compte '.$provider.' ne fournit pas d’e-mail.']);
        }

        // Existing user → link provider if needed and login
        if ($user = User::where('email', $email)->first()) {
            if ($provider === 'google'   && empty($user->google_id))   $user->google_id   = $oauth->getId();
            if ($provider === 'facebook' && empty($user->facebook_id)) $user->facebook_id = $oauth->getId();
            if (empty($user->provider))    $user->provider    = $provider;
            if (empty($user->provider_id)) $user->provider_id = $oauth->getId();
            $user->save();

            Auth::login($user, true);

            // ⬅️ Use role-based default
            return redirect()->intended($this->redirectAfterLogin($user));
        }

        // New user → stash payload and go to onboarding (phone + role)
        session([
            'social_signup' => [
                'provider'    => $provider,
                'provider_id' => $oauth->getId(),
                'email'       => $email,
                'name'        => $oauth->getName(),
                'prenom'      => $oauth->user['given_name']  ?? Str::before($oauth->getName(), ' ') ?? '',
                'nom'         => $oauth->user['family_name'] ?? Str::after($oauth->getName(),  ' ') ?? '',
                'avatar'      => $oauth->getAvatar(),
            ],
        ]);

        return redirect()->route('onboarding.social');
    }
}
