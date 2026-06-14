<?php

namespace App\Events;

use App\Models\Supplier;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SupplierUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Supplier $supplier,
        public string $action = 'updated',
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('ams.suppliers');
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->supplier->id,
            'action' => $this->action,
            'name' => $this->supplier->name,
            'is_active' => $this->supplier->is_active,
        ];
    }
}
