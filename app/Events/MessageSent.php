<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        $this->message = $message->load('sender');
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
        ];
    }

    public function broadcastAs()
    {
        return 'MessageSent';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id'          => $this->message->id,
                'sender_id'   => $this->message->sender_id,
                'receiver_id' => $this->message->receiver_id,
                'content'     => $this->message->content,
                'type'        => $this->message->type,
                'file_path'   => $this->message->file_path,
                'file_name'   => $this->message->file_name,
                'file_size'   => $this->message->file_size,
                'file_url'    => $this->message->file_path ? url('/media/' . $this->message->file_path) : null,
                'is_read'     => $this->message->is_read,
                'created_at'  => $this->message->created_at,
                'sender' => [
                    'id'     => $this->message->sender->id,
                    'name'   => $this->message->sender->name,
                    'avatar' => $this->message->sender->avatar
                        ? asset('storage/' . $this->message->sender->avatar)
                        : 'https://ui-avatars.com/api/?name=' . urlencode($this->message->sender->name),
                ],
            ],
        ];
    }
}