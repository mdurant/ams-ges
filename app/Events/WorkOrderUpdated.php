<?php

namespace App\Events;

use App\Models\WorkOrder;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WorkOrderUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public WorkOrder $workOrder,
        public string $action = 'updated',
    ) {
        $this->workOrder->loadMissing(['ticket', 'asset', 'assignee']);
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('ams.work-orders');
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->workOrder->id,
            'action' => $this->action,
            'folio' => $this->workOrder->folio,
            'summary' => $this->workOrder->summary,
            'status' => $this->workOrder->status,
            'type' => $this->workOrder->type,
            'ticket' => $this->workOrder->ticket?->folio,
            'asset' => $this->workOrder->asset?->name,
            'assignee' => $this->workOrder->assignee?->name,
        ];
    }
}
