<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketMessageSent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $ticketId;
    public $message;

    public function __construct($ticketId, $message)
    {
        $this->ticketId = $ticketId;
        $this->message = $message;
    }

    public function broadcastOn()
    {
        return new Channel('ticket.' . $this->ticketId);
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }
}
