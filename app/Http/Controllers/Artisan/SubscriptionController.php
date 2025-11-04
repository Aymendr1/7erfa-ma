<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\BankTransfer;
use Illuminate\Http\Request;

// 🔔 Notifs admin
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SimpleNotification;

class SubscriptionController extends Controller
{
    /** Affiche l’écran des offres (3 cartes + modal) */
    public function index()
    {
        return view('artisan.payments.pricing');
    }

    /**
     * L’utilisateur confirme le paiement par virement dans la modal.
     * On enregistre un virement "pending" pour validation côté admin.
     *
     * GET /artisan/payments/bank/{plan}?period=monthly|annual&ref=PRO-...
     */
    public function start(Request $request, string $plan)
    {
        $user   = $request->user();
        $period = $request->query('period', 'monthly');   // monthly | annual
        $ref    = $request->query('ref');                 // généré côté JS

        // 🚫 1) Déjà sur un plan payant actif ? on bloque
        if (method_exists($user, 'hasActivePaidPlan') && $user->hasActivePaidPlan()) {
            $end = $user->plan_expires_at
                ? $user->plan_expires_at->timezone(config('app.timezone'))->format('d/m/Y')
                : null;

            return redirect()
                ->route('artisan.plan.index')
                ->with('error', 'Vous avez déjà un abonnement '
                    . ucfirst($user->plan)
                    . ($end ? " actif jusqu’au {$end}" : " actif")
                    . '. Vous pourrez renouveler après expiration.');
        }

        // 🚫 2) Un virement est déjà en attente ? on bloque
        if (method_exists($user, 'pendingTransfers') && $user->pendingTransfers()->exists()) {
            return redirect()
                ->route('artisan.plan.index')
                ->with('error', "Un virement est déjà en attente de validation. Merci de patienter.");
        }

        // 💰 Lookup du prix depuis config/plans.php
        // (supporte plans.pro.prices.monthly OU plans.pro.monthly)
        $amount = data_get(config('plans'), "$plan.prices.$period")
               ?? data_get(config('plans'), "$plan.$period")
               ?? 0;

        // Idempotence douce : éviter doublons exacts (user/plan/period pending)
        $existing = BankTransfer::where([
            'user_id' => $user->id,
            'plan'    => $plan,
            'period'  => $period,
            'status'  => 'pending',
        ])->latest()->first();

        $created = $existing;
        if (!$existing) {
            $created = BankTransfer::create([
                'user_id'   => $user->id,
                'plan'      => $plan,
                'period'    => $period,
                'amount'    => (int) $amount,
                'reference' => $ref ?: ('SUB-'.$user->id.'-'.$plan.'-'.substr($period,0,1).'-'.now()->format('YmdHis')),
                'status'    => 'pending',
            ]);

            // 🔔 Notifier les admins (une seule fois, à la création)
            try {
                $admins = User::where('role', 'admin')->get(); // adapte si besoin
                if ($admins->count() > 0) {
                    $who         = $user->name ?? ('Artisan #'.$user->id);
                    $periodLabel = $period === 'annual' ? 'annuel' : 'mensuel';
                    $currency    = data_get(config('plans'), 'currency', 'MAD');
                    $refTxt      = $created->reference ? " • Ref: {$created->reference}" : '';
                    $text        = "{$who} a démarré un virement pour le plan « {$plan} » ({$amount} {$currency}, {$periodLabel}){$refTxt}.";
                    $url         = route('admin.virements.index');

                    // ⚠ inclut 'kind' => 'payment' pour le bon routage admin
                    Notification::send($admins, new SimpleNotification($text, $url, [
                        'kind' => 'payment',
                    ]));
                }
            } catch (\Throwable $e) {
                report($e); // log mais ne casse pas le flux utilisateur
            }
        }

        // Message succès (affiche la ref créée si dispo, sinon celle fournie)
        $refShown = $created?->reference ?: ($ref ?: '—');

        return redirect()
            ->route('artisan.plan.index')
            ->with('success', "Virement enregistré. Référence: {$refShown}. Nous validerons dès réception.");
}
}