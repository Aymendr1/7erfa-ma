<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankTransfer;
use App\Services\SubscriptionService;
use App\Notifications\SimpleNotification; // ⬅ ajout
use Illuminate\Http\Request;

class BankTransferController extends Controller
{
    public function index()
    {
        $items = BankTransfer::with('user')->latest()->paginate(30);
        return view('admin.virements.index', compact('items'));
    }

    public function approve(BankTransfer $virement, SubscriptionService $subs)
    {
        if ($virement->status !== 'pending') {
            return back()->with('error', 'Ce virement a déjà été traité.');
        }

        // activer l’abonnement
        $subs->activate($virement->user, $virement->plan, $virement->period);

        $virement->update([
            'status'   => 'approved',
            'paid_at'  => now(),
            'admin_id' => auth()->id(),
        ]);

        // ✅ Notifier l’artisan
        if ($virement->user) {
            $plan   = ucfirst($virement->plan);
            $period = in_array($virement->period, ['annual','yearly']) ? 'annuel' : 'mensuel';

            $virement->user->notify(new SimpleNotification(
                text: "Votre virement pour le plan « {$plan} » ({$period}) a été validé.",
                url:  route('artisan.plan.index'),
                extra: ['kind' => 'payment', 'status' => 'approved', 'virement_id' => $virement->id]
            ));
        }

        return back()->with('success', 'Virement validé et abonnement activé.');
    }

    public function reject(BankTransfer $virement)
    {
        if ($virement->status !== 'pending') {
            return back()->with('error', 'Ce virement a déjà été traité.');
        }

        $virement->update([
            'status'   => 'rejected',
            'admin_id' => auth()->id(),
        ]);

        // ✅ Notifier l’artisan
        if ($virement->user) {
            $plan   = ucfirst($virement->plan);
            $period = in_array($virement->period, ['annual','yearly']) ? 'annuel' : 'mensuel';

            $virement->user->notify(new SimpleNotification(
                text: "Votre virement pour le plan « {$plan} » ({$period}) a été rejeté.",
                url:  route('artisan.plan.index'),
                extra: ['kind' => 'payment', 'status' => 'rejected', 'virement_id' => $virement->id]
            ));
        }

        return back()->with('success', 'Virement rejeté.');
}
}