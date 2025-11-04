<?php

// app/Http/Controllers/AvisVoteController.php
namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\AvisVote;
use Illuminate\Http\Request;

// 🔔 ajouts pour la notification
use App\Models\User;
use App\Models\Service;
use App\Notifications\SimpleNotification;

class AvisVoteController extends Controller
{
    public function vote(Request $req, Avis $avis)
    {
        $req->validate(['vote' => 'required|in:up,down,clear']);

        $userId   = $req->user()->id;
        $existing = AvisVote::where('avis_id', $avis->id)->where('user_id', $userId)->first();

        $becameUp = false; // 👉 passera à true si l’action aboutit à un upvote

        if ($req->vote === 'clear') {
            if ($existing) $existing->delete();
        } else {
            $newVal = $req->vote === 'up' ? 1 : -1;

            if ($existing && $existing->vote === $newVal) {
                // même clic que l’état actuel => on supprime (toggle off)
                $existing->delete();
            } else {
                AvisVote::updateOrCreate(
                    ['avis_id' => $avis->id, 'user_id' => $userId],
                    ['vote'    => $newVal]
                );
                if ($newVal === 1) {
                    $becameUp = true; // 👍 on vient de devenir un "like"
                }
            }
        }

        // Comptes + état perso
        $up   = $avis->votes()->where('vote', 1)->count();
        $down = $avis->votes()->where('vote', -1)->count();
        $mine = optional(
            AvisVote::where('avis_id', $avis->id)->where('user_id', $userId)->first()
        )->vote;

        // 🔔 Notifier l’artisan UNIQUEMENT si on vient de créer/passer à un upvote
        if ($becameUp) {
            $artisanUserId = (int) $avis->user_artisan_id;
            if ($artisanUserId && $artisanUserId !== (int) $userId) {
                if ($artisanUser = User::find($artisanUserId)) {
                    $actorName   = $req->user()->name ?? 'Un utilisateur';
                    $serviceTitle = Service::where('id', $avis->service_id)->value('titre') ?: 'votre service';
                    $url          = route('services.show', $avis->service_id) . '#avis-' . $avis->id;

                    $text = "{$actorName} a aimé un avis sur votre service « {$serviceTitle} »";
                    try {
                        $artisanUser->notify(new SimpleNotification($text, $url));
                    } catch (\Throwable $e) {
                        report($e); // ne casse pas la réponse JSON
                    }
                }
            }
        }

        return response()->json([
            'up'   => $up,
            'down' => $down,
            'mine' => $mine === 1 ? 'up' : ($mine === -1 ? 'down' : null),
   ]);
}
}