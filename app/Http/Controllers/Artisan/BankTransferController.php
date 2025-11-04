<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankTransfer;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

// ⬇ AJOUTS
use Illuminate\Support\Facades\Notification;
use App\Notifications\SimpleNotification;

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

        // ⬇ NOTIFIER L’ARTISAN
        if ($virement->user) {
            $plan   = ucfirst($virement->plan);
            $period = $virement->period === 'annual' ? 'annuel' : 'mensuel';
            $text   = "Votre virement pour le plan « {$plan} » ({$period}) a été validé.";
            $url    = route('artisan.plan.index');

            Notification::send($virement->user, new SimpleNotification(
                text: $text,
                url:  $url,
                extra: ['kind' => 'payment', 'status' => 'approved']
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

        // ⬇ NOTIFIER L’ARTISAN
        if ($virement->user) {
            $plan   = ucfirst($virement->plan);
            $period = $virement->period === 'annual' ? 'annuel' : 'mensuel';
            $text   = "Votre virement pour le plan « {$plan} » ({$period}) a été rejeté.";
            $url    = route('artisan.plan.index');

            Notification::send($virement->user, new SimpleNotification(
                text: $text,
                url:  $url,
                extra: ['kind' => 'payment', 'status' => 'rejected']
            ));
        }

        return back()->with('success', 'Virement rejeté.');
}
}