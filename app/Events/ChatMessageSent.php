<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ChatMessageSent implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(public ChatMessage $message) {}

    public function broadcastOn(): array
    {
        // le destinataire écoute son canal privé
        return [new PrivateChannel('chat.' . $this->message->receiver_id)];
    }

    public function broadcastAs(): string
    {
        return 'ChatMessageSent';
    }

    public function broadcastWith(): array
    {
        $m = $this->message;

        // URL publique du fichier si présent (nécessite `php artisan storage:link`)
        $fileUrl = $m->file_path
            ? Storage::disk('public')->url($m->file_path)
            : null;

        return [
            'message' => [
                'id'           => $m->id,
                'sender_id'    => $m->sender_id,
                'receiver_id'  => $m->receiver_id,
                'content'      => $m->content,
                'created_at'   => optional($m->created_at)->toISOString(),
                'delivered_at' => optional($m->delivered_at)->toISOString(),
                'read_at'      => optional($m->read_at)->toISOString(),
                'file_name'    => $m->file_name,
                'file_type'    => $m->file_type,
                'file_size'    => $m->file_size,
                'file_url'     => $fileUrl,
            ],
        ];
    }
}
