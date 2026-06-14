<?php

namespace App\Events;

use App\Models\Asset;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssetUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Asset $asset,
        public string $action = 'updated',
    ) {
        $this->asset->loadMissing(['category', 'location', 'assignee']);
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('ams.assets');
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->asset->id,
            'action' => $this->action,
            'code' => $this->asset->code,
            'name' => $this->asset->name,
            'status' => $this->asset->status,
            'criticality' => $this->asset->criticality,
            'category' => $this->asset->category?->name,
            'location' => $this->asset->location?->name,
            'assignee' => $this->asset->assignee?->name,
        ];
    }
}
