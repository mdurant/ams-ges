<?php

namespace App\Livewire\Ams\Tickets;

use App\Events\TicketUpdated;
use App\Models\Asset;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[On('ams.ticket.updated')]
#[On('ams.asset.updated')]
#[On('ams.user.updated')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $status = '';

    public ?int $editingId = null;

    /**
     * @var array<string, mixed>
     */
    public array $form = [
        'asset_id' => null,
        'assignee_id' => null,
        'title' => '',
        'description' => '',
        'priority' => 'medium',
        'status' => 'open',
        'sla_due_at' => null,
    ];

    public function save(): void
    {
        $ticket = $this->editingId ? Ticket::query()->findOrFail($this->editingId) : new Ticket;
        $this->authorize($ticket->exists ? 'update' : 'create', $ticket);

        $rules = [
            'form.asset_id' => ['nullable', 'exists:assets,id'],
            'form.assignee_id' => ['nullable', 'exists:users,id'],
            'form.title' => ['required', 'max:255'],
            'form.description' => ['required', 'string'],
            'form.priority' => ['required', Rule::in(Ticket::PRIORITIES)],
            'form.status' => ['required', Rule::in(Ticket::STATUSES)],
            'form.sla_due_at' => ['nullable', 'date'],
        ];

        if (! Auth::user()->can('tickets.assign')) {
            $rules['form.assignee_id'][] = 'prohibited';
        }

        $validated = $this->validate($rules)['form'];
        $validated['requester_id'] = $ticket->requester_id ?: Auth::id();
        $validated['folio'] = $ticket->folio ?: $this->nextFolio();
        $validated['resolved_at'] = in_array($validated['status'], ['resolved', 'closed'], true) ? now() : null;

        $ticket->fill($validated)->save();
        TicketUpdated::dispatch($ticket, $ticket->wasRecentlyCreated ? 'created' : 'updated');

        $this->resetForm();
        session()->flash('status', 'Ticket guardado correctamente.');
    }

    public function edit(int $id): void
    {
        $ticket = Ticket::query()->findOrFail($id);
        $this->authorize('update', $ticket);

        $this->editingId = $ticket->id;
        $this->form = [
            'asset_id' => $ticket->asset_id,
            'assignee_id' => $ticket->assignee_id,
            'title' => $ticket->title,
            'description' => $ticket->description,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'sla_due_at' => $ticket->sla_due_at?->format('Y-m-d\TH:i'),
        ];
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->form = [
            'asset_id' => null,
            'assignee_id' => null,
            'title' => '',
            'description' => '',
            'priority' => 'medium',
            'status' => 'open',
            'sla_due_at' => null,
        ];
    }

    public function render()
    {
        $this->authorize('viewAny', Ticket::class);

        return view('livewire.ams.tickets.index', [
            'tickets' => Ticket::query()
                ->visibleTo(Auth::user())
                ->with(['asset', 'requester', 'assignee'])
                ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
                ->latest()
                ->paginate(10),
            'assets' => Asset::query()->orderBy('name')->get(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'priorities' => Ticket::PRIORITIES,
            'statuses' => Ticket::STATUSES,
        ])->layout('layouts.app');
    }

    private function nextFolio(): string
    {
        return 'TK-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
    }
}
