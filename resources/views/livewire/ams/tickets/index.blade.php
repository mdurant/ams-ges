<div class="grid gap-6 xl:grid-cols-[minmax(0,420px)_1fr]">
    <section class="form-panel">
        <div class="border-b border-border-soft pb-5">
            <p class="page-eyebrow">Soporte</p>
            <h1 class="mt-2 text-xl font-bold">{{ $editingId ? 'Editar ticket' : 'Nuevo ticket' }}</h1>
            <p class="page-subtitle">Registra solicitudes, prioridad, SLA y asignación.</p>
        </div>

        <form wire:submit="save" class="mt-6 space-y-4">
            <div>
                <label>Activo</label>
                <select wire:model="form.asset_id">
                    <option value="">Sin activo</option>
                    @foreach ($assets as $asset)
                        <option value="{{ $asset->id }}">{{ $asset->code }} · {{ $asset->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Título<span class="required-mark">*</span></label>
                <input wire:model="form.title" placeholder="Describe brevemente el problema">
                @error('form.title') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Descripción<span class="required-mark">*</span></label>
                <textarea wire:model="form.description" rows="4" placeholder="Detalle del incidente o solicitud"></textarea>
                @error('form.description') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label>Prioridad</label>
                    <select wire:model="form.priority">
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}">{{ $priority }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Estado</label>
                    <select wire:model="form.status">
                        @foreach ($statuses as $ticketStatus)
                            <option value="{{ $ticketStatus }}">{{ $ticketStatus }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @can('tickets.assign')
                <div>
                    <label>Asignado a</label>
                    <select wire:model="form.assignee_id">
                        <option value="">Sin asignar</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endcan

            <div>
                <label>SLA</label>
                <input type="datetime-local" wire:model="form.sla_due_at">
            </div>

            <div class="flex flex-col gap-3 border-t border-border-soft pt-5 sm:flex-row">
                <button type="submit" class="btn-primary">Guardar</button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="btn-secondary">Cancelar</button>
                @endif
            </div>
        </form>
    </section>

    <section class="app-card">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold">Tickets</h2>
                <p class="page-subtitle">Solicitudes, SLA y asignaciones.</p>
            </div>
            <select wire:model.live="status" class="sm:max-w-xs">
                <option value="">Todos los estados</option>
                @foreach ($statuses as $ticketStatus)
                    <option value="{{ $ticketStatus }}">{{ $ticketStatus }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-5 space-y-3">
            @foreach ($tickets as $ticket)
                <article class="list-item">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0">
                            <p class="font-semibold">{{ $ticket->folio }} · {{ $ticket->title }}</p>
                            <p class="mt-1 text-sm text-text-secondary">{{ $ticket->asset?->name ?? 'Sin activo' }} · solicitado por {{ $ticket->requester->name }}</p>
                            <p class="mt-2 text-sm text-text-secondary">{{ Str::limit($ticket->description, 120) }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2 lg:justify-end">
                            <span class="badge-neutral">{{ $ticket->priority }}</span>
                            <span class="badge-brand">{{ $ticket->status }}</span>
                            @if ($ticket->sla_due_at)
                                <span class="badge-warning">{{ $ticket->sla_due_at->format('d-m H:i') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3 flex flex-col gap-2 border-t border-border-soft pt-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                        <span class="text-text-secondary">Asignado: {{ $ticket->assignee?->name ?? 'Sin asignar' }}</span>
                        @can('update', $ticket)
                            <button wire:click="edit({{ $ticket->id }})" class="btn-ghost self-start sm:self-auto">Editar</button>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-5">{{ $tickets->links() }}</div>
    </section>
</div>
