<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class SubscriptionService
{
    public function activate(User $user, string $plan, string $period): void
    {
        $months = (int) (config("plans.periods.$period") ?? 1);
        $expires = Carbon::now()->copy()->addMonths($months);

        $user->plan = $plan;
        $user->plan_period = $period;
        $user->plan_expires_at = $expires;

        if ($plan === 'premium') {
            // Mise en avant (ex: 30 jours)
            $user->featured_until = Carbon::now()->copy()->addDays(30);

            // Badge recommandé si règle respectée
            $rules = config('plans.premium.recommend_rules', ['min_avg'=>4.0,'min_reviews'=>3]);
            $user->recommended_badge = $this->meetsRecommendationRules($user, $rules);
        }

        $user->save();
    }

    protected function meetsRecommendationRules(User $user, array $rules): bool
    {
        // Adaptez ça à vos tables réelles d’avis
        $artisan = $user->artisan ?? null;
        if (!$artisan) return false;

        // Exemple: moyenne sur tous ses services
        $notes = \App\Models\Avis::whereIn('service_id', $artisan->services()->pluck('id'))->pluck('note');
        $avg   = $notes->avg() ?? 0;
        $count = $notes->count();

        return $count >= ($rules['min_reviews'] ?? 3) && $avg >= ($rules['min_avg'] ?? 4.0);
    }
}
