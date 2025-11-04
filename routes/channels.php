<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Default user private channel
|--------------------------------------------------------------------------
| Utilisé par les notifications Laravel (private-App.Models.User.{id}).
*/
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

/*
|--------------------------------------------------------------------------
| (Facultatif) Tes canaux chat déjà utilisés
|--------------------------------------------------------------------------
| Dispo quand on réactivera le temps réel. Les laisser ici évite les erreurs.
*/
Broadcast::channel('chat.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('chat.thread.{userA}.{userB}', function ($user, $userA, $userB) {
    if ((int) $user->id === (int) $userA || (int) $user->id === (int) $userB) {
        return [
            'id'     => $user->id,
            'name'   => ($user->name ?? trim(($user->prenom ?? '').' '.($user->nom ?? ''))) ?: 'User #'.$user->id,
            'avatar' => $user->profile_photo_url ?? null,
        ];
    }
    return false;
});