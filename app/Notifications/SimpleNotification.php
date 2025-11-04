<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

// ⬇ AJOUTS
use App\Notifications\Channels\SmsChannel;
use App\Notifications\Channels\WhatsAppChannel;

class SimpleNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $text,
        public ?string $url = null,
        public array $extra = []
    ) {
        if (!isset($this->extra['kind'])) {
            $t = mb_strtolower($this->text);
            if (str_contains($t, 'virement') || str_contains($t, 'paiement') || str_contains($t, 'payment')) {
                $this->extra['kind'] = 'payment';
            }
        }
    }

    public function via($notifiable): array
    {
        $channels = ['database'];

        // email si autorisé (déjà en place chez toi)
        if (($notifiable->notify_email ?? false) && filter_var($notifiable->email, FILTER_VALIDATE_EMAIL)) {
            $channels[] = 'mail';
        }

        // ⬇ SMS & WhatsApp seulement si autorisés + numéro dispo
        if (($notifiable->notify_sms ?? false) && !empty($notifiable->telephone_e164)) {
            $channels[] = SmsChannel::class;
        }
        if (($notifiable->notify_whatsapp ?? false) && !empty($notifiable->telephone_e164)) {
            $channels[] = WhatsAppChannel::class;
        }

        return $channels;
    }

    public function toDatabase($notifiable): array
    {
        return array_merge([
            'text' => $this->text,
            'url'  => $this->url,
        ], $this->extra ?? []);
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }

    // ⬇ corps des messages (utilisés par les channels custom)
    public function toSms($notifiable): string
    {
        // court et sans HTML
        return $this->url ? "{$this->text} → {$this->url}" : $this->text;
    }

    public function toWhatsApp($notifiable): string
    {
        // idem SMS
        return $this->toSms($notifiable);
    }

    // (Si tu utilises déjà l’email, garde ton toMail() existant)
}