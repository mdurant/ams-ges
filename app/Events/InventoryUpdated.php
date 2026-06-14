<?php

namespace App\Events;

use App\Models\InventoryMovement;
use App\Models\SparePart;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InventoryUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public SparePart $sparePart,
        public ?InventoryMovement $movement = null,
        public string $action = 'updated',
    ) {
        $this->sparePart->loadMissing('supplier');
        $this->movement?->loadMissing(['workOrder', 'user']);
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('ams.inventory');
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->sparePart->id,
            'action' => $this->action,
            'sku' => $this->sparePart->sku,
            'name' => $this->sparePart->name,
            'stock_current' => $this->sparePart->stock_current,
            'stock_min' => $this->sparePart->stock_min,
            'supplier' => $this->sparePart->supplier?->name,
            'movement' => $this->movement ? [
                'id' => $this->movement->id,
                'type' => $this->movement->type,
                'quantity' => $this->movement->quantity,
                'work_order' => $this->movement->workOrder?->folio,
                'user' => $this->movement->user?->name,
            ] : null,
        ];
    }
}
