<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserEventNotification extends Notification
{
    use Queueable;

    public string $text;
    public ?string $url;
    public array $meta;

    /**
     * @param string      $text  Message court (obligatoire)
     * @param string|null $url   Lien de redirection (ex: route('services.show', $id))
     * @param array       $meta  Données libres (facultatif)
     */
    public function __construct(string $text, ?string $url = null, array $meta = [])
    {
        $this->text = $text;
        $this->url  = $url;
        $this->meta = $meta;
    }

    /** Pas de queue ni broadcast pour l’instant */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /** Stocké dans la colonne data de la table notifications */
    public function toArray($notifiable): array
    {
        return [
            'text' => $this->text,
            'url'  => $this->url,
            'meta' => $this->meta,
  ];
}
}