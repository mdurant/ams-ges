<?php

namespace App\Livewire\Ams\WorkOrders;

use App\Events\WorkOrderUpdated;
use App\Models\Asset;
use App\Models\Ticket;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[On('ams.work-order.updated')]
#[On('ams.ticket.updated')]
#[On('ams.asset.updated')]
#[On('ams.user.updated')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    public ?int $editingId = null;

    /**
     * @var array<string, mixed>
     */
    public array $form = [
        'ticket_id' => null,
        'asset_id' => null,
        'assigned_to' => null,
        'type' => 'corrective',
        'status' => 'scheduled',
        'scheduled_at' => null,
        'summary' => '',
        'resolution_notes' => '',
    ];

    public function save(): void
    {
        $workOrder = $this->editingId ? WorkOrder::query()->findOrFail($this->editingId) : new WorkOrder;
        $this->authorize($workOrder->exists ? 'update' : 'create', $workOrder);

        $validated = $this->validate([
            'form.ticket_id' => ['nullable', 'exists:tickets,id'],
            'form.asset_id' => ['nullable', 'exists:assets,id'],
            'form.assigned_to' => ['nullable', 'exists:users,id'],
            'form.type' => ['required', Rule::in(WorkOrder::TYPES)],
            'form.status' => ['required', Rule::in(WorkOrder::STATUSES)],
            'form.scheduled_at' => ['nullable', 'date'],
            'form.summary' => ['required', 'max:255'],
            'form.resolution_notes' => ['nullable', 'string'],
        ])['form'];

        $validated['folio'] = $workOrder->folio ?: $this->nextFolio();
        $validated['started_at'] = $validated['status'] === 'in_progress' ? ($workOrder->started_at ?: now()) : $workOrder->started_at;
        $validated['completed_at'] = $validated['status'] === 'completed' ? now() : null;

        $workOrder->fill($validated)->save();
        WorkOrderUpdated::dispatch($workOrder, $workOrder->wasRecentlyCreated ? 'created' : 'updated');

        session()->flash('status', 'Orden de trabajo guardada correctamente.');
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $workOrder = WorkOrder::query()->findOrFail($id);
        $this->authorize('update', $workOrder);

        $this->editingId = $workOrder->id;
        $this->form = [
            'ticket_id' => $workOrder->ticket_id,
            'asset_id' => $workOrder->asset_id,
            'assigned_to' => $workOrder->assigned_to,
            'type' => $workOrder->type,
            'status' => $workOrder->status,
            'scheduled_at' => $workOrder->scheduled_at?->format('Y-m-d\TH:i'),
            'summary' => $workOrder->summary,
            'resolution_notes' => $workOrder->resolution_notes,
        ];
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->form = [
            'ticket_id' => null,
            'asset_id' => null,
            'assigned_to' => null,
            'type' => 'corrective',
            'status' => 'scheduled',
            'scheduled_at' => null,
            'summary' => '',
            'resolution_notes' => '',
        ];
    }

    public function render()
    {
        $this->authorize('viewAny', WorkOrder::class);

        return view('livewire.ams.work-orders.index', [
            'workOrders' => WorkOrder::query()->with(['ticket', 'asset', 'assignee'])->latest()->paginate(10),
            'tickets' => Ticket::query()->orderByDesc('id')->limit(100)->get(),
            'assets' => Asset::query()->orderBy('name')->get(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'types' => WorkOrder::TYPES,
            'statuses' => WorkOrder::STATUSES,
        ])->layout('layouts.app');
    }

    private function nextFolio(): string
    {
        return 'OT-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
    }
}
