<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public string $action = 'updated',
    ) {
        $this->ticket->loadMissing(['asset', 'assignee']);
    }

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        $channels = [new PrivateChannel('ams.tickets')];

        foreach (array_unique(array_filter([$this->ticket->requester_id, $this->ticket->assignee_id])) as $userId) {
            $channels[] = new PrivateChannel("ams.users.{$userId}");
        }

        return $channels;
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->ticket->id,
            'action' => $this->action,
            'folio' => $this->ticket->folio,
            'title' => $this->ticket->title,
            'status' => $this->ticket->status,
            'priority' => $this->ticket->priority,
            'asset' => $this->ticket->asset?->name,
            'assignee' => $this->ticket->assignee?->name,
        ];
    }
}
