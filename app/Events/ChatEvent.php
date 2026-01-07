<?php

namespace App\Events;

use App\Models\Friend;
use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ChatEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $room_id;
    public int $sender_id;
    public int $reciever_id;
    public string $message;
    public string $type;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $sender_id, int $reciever_id, string $message, string $type)
    {
        $this->sender_id = $sender_id;
        $this->reciever_id = $reciever_id;
        $this->message = $message;
        $this->type = $type;
        $this->room_id = Friend::getRoom($sender_id, $reciever_id)[0];

        if(Friend::relation($sender_id, $reciever_id) == 'accepted') 
            Message::add($sender_id, $reciever_id, $message, $type);
    }

    public function broadcastAs()
    {
        return 'chat';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('chatroom.'.$this->room_id);
    }
}
