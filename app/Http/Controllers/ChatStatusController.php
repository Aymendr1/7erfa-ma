<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Support\Facades\Auth;

class ChatStatusController extends Controller
{
    /**
     * Marque un message comme "delivered" (reçu par le device du destinataire).
     * Seul le destinataire peut poser ce statut.
     */
    public function delivered(ChatMessage $message)
    {
        abort_unless($message->receiver_id === Auth::id(), 403);

        if (is_null($message->delivered_at)) {
            $message->delivered_at = now();
            $message->save();
        }

        return response()->json([
            'id'           => $message->id,
            'delivered_at' => $message->delivered_at?->toISOString(),
            'read_at'      => $message->read_at?->toISOString(),
        ]);
    }

    /**
     * Marque un message comme "read" (vu). Aligne delivered_at si nécessaire.
     * Seul le destinataire peut poser ce statut.
     */
    public function read(ChatMessage $message)
    {
        abort_unless($message->receiver_id === Auth::id(), 403);

        if (is_null($message->read_at)) {
            $message->read_at = now();

            // Si jamais "delivered" n'était pas encore posé, on l'aligne sur read_at
            if (is_null($message->delivered_at)) {
                $message->delivered_at = $message->read_at;
            }

            $message->save();
        }

        return response()->json([
            'id'           => $message->id,
            'read_at'      => $message->read_at?->toISOString(),
            'delivered_at' => $message->delivered_at?->toISOString(),
        ]);
    }
}
