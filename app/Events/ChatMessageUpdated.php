<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class ChatMessageUpdated implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(public ChatMessage $message) {}

    public function broadcastOn(): array
    {
        // Chaque utilisateur impliqué doit recevoir l'update
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
            new PrivateChannel('chat.' . $this->message->sender_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ChatMessageUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id'         => (int) $this->message->id,
                'content'    => (string) $this->message->content,
                'sender_id'  => (int) $this->message->sender_id,
                'receiver_id'=> (int) $this->message->receiver_id,
                'status'     => $this->message->status ?? 'sent',
                'updated_at' => optional($this->message->updated_at)->toISOString(),
            ],
  ];
}
}