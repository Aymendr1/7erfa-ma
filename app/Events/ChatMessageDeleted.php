<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class ChatMessageDeleted implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(public ChatMessage $message) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
            new PrivateChannel('chat.' . $this->message->sender_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ChatMessageDeleted';
    }

    public function broadcastWith(): array
    {
        return [
            'id'          => (int) $this->message->id,
            'sender_id'   => (int) $this->message->sender_id,
            'receiver_id' => (int) $this->message->receiver_id,
  ];
}
}