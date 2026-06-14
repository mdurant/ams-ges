<?php

namespace App\Livewire\Ams;

use App\Models\Asset;
use App\Models\SparePart;
use App\Models\Ticket;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

#[On('ams.ticket.updated')]
#[On('ams.asset.updated')]
#[On('ams.work-order.updated')]
#[On('ams.inventory.updated')]
#[On('ams.user.updated')]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $canViewAssets = $user->can('assets.view');
        $canViewTickets = $user->can('tickets.view') || $user->can('tickets.create');
        $canViewWorkOrders = $user->can('work-orders.view');
        $canViewInventory = $user->can('inventory.view');

        return view('livewire.ams.dashboard', [
            'metrics' => [
                'assets' => $canViewAssets ? Asset::query()->count() : 0,
                'criticalAssets' => $canViewAssets ? Asset::query()->where('criticality', 'critical')->count() : 0,
                'openTickets' => $canViewTickets
                    ? Ticket::query()->visibleTo($user)->whereNotIn('status', ['resolved', 'closed', 'cancelled'])->count()
                    : 0,
                'lateTickets' => $canViewTickets
                    ? Ticket::query()
                        ->visibleTo($user)
                        ->whereNotNull('sla_due_at')
                        ->where('sla_due_at', '<', now())
                        ->whereNotIn('status', ['resolved', 'closed', 'cancelled'])
                        ->count()
                    : 0,
                'workOrders' => $canViewWorkOrders ? WorkOrder::query()->whereIn('status', ['scheduled', 'in_progress'])->count() : 0,
                'lowStock' => $canViewInventory ? SparePart::query()->whereColumn('stock_current', '<=', 'stock_min')->count() : 0,
            ],
            'tickets' => $canViewTickets
                ? Ticket::query()->visibleTo($user)->with(['asset', 'assignee'])->latest()->limit(8)->get()
                : collect(),
            'workOrders' => $canViewWorkOrders
                ? WorkOrder::query()->with(['asset', 'assignee'])->latest()->limit(8)->get()
                : collect(),
        ])->layout('layouts.app');
    }
}
