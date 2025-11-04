<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ContactMessageReceived extends Notification
{
    use Queueable;

    public function __construct(public ContactMessage $message) {}

    public function via($notifiable): array
    {
        // tu peux ajouter "mail" si tu veux un email aussi
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'   => 'contact_message',
            'id'     => $this->message->id,
            'text'   => "Nouveau message de {$this->message->nom} ({$this->message->email})",
            'url'    => route('admin.messages.show', $this->message->id),
            'meta'   => [
                'email' => $this->message->email,
                'nom'   => $this->message->nom,
            ],
  ];
}
}