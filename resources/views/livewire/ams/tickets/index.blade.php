<div class="grid gap-6 xl:grid-cols-[420px_1fr]">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h1 class="text-xl font-bold">{{ $editingId ? 'Editar ticket' : 'Nuevo ticket' }}</h1>
        <form wire:submit="save" class="mt-5 space-y-4">
            <div>
                <label class="text-sm font-medium">Activo</label>
                <select wire:model="form.asset_id" class="mt-1 w-full rounded-xl border-slate-300">
                    <option value="">Sin activo</option>
                    @foreach ($assets as $asset)
                        <option value="{{ $asset->id }}">{{ $asset->code }} · {{ $asset->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Título</label>
                <input wire:model="form.title" class="mt-1 w-full rounded-xl border-slate-300">
                @error('form.title') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Descripción</label>
                <textarea wire:model="form.description" rows="4" class="mt-1 w-full rounded-xl border-slate-300"></textarea>
                @error('form.description') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-medium">Prioridad</label>
                    <select wire:model="form.priority" class="mt-1 w-full rounded-xl border-slate-300">
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}">{{ $priority }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Estado</label>
                    <select wire:model="form.status" class="mt-1 w-full rounded-xl border-slate-300">
                        @foreach ($statuses as $ticketStatus)
                            <option value="{{ $ticketStatus }}">{{ $ticketStatus }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @can('tickets.assign')
                <div>
                    <label class="text-sm font-medium">Asignado a</label>
                    <select wire:model="form.assignee_id" class="mt-1 w-full rounded-xl border-slate-300">
                        <option value="">Sin asignar</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endcan

            <div>
                <label class="text-sm font-medium">SLA</label>
                <input type="datetime-local" wire:model="form.sla_due_at" class="mt-1 w-full rounded-xl border-slate-300">
            </div>

            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-950 px-4 py-2 font-semibold text-white">Guardar</button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="rounded-xl border border-slate-300 px-4 py-2">Cancelar</button>
                @endif
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-bold">Tickets</h2>
                <p class="text-sm text-slate-500">Solicitudes, SLA y asignaciones.</p>
            </div>
            <select wire:model.live="status" class="rounded-xl border-slate-300">
                <option value="">Todos los estados</option>
                @foreach ($statuses as $ticketStatus)
                    <option value="{{ $ticketStatus }}">{{ $ticketStatus }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-5 space-y-3">
            @foreach ($tickets as $ticket)
                <article class="rounded-2xl border border-slate-100 p-4">
                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                        <div>
                            <p class="font-semibold">{{ $ticket->folio }} · {{ $ticket->title }}</p>
                            <p class="text-sm text-slate-500">{{ $ticket->asset?->name ?? 'Sin activo' }} · solicitado por {{ $ticket->requester->name }}</p>
                            <p class="mt-2 text-sm text-slate-600">{{ Str::limit($ticket->description, 120) }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2 md:justify-end">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ $ticket->priority }}</span>
                            <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-700">{{ $ticket->status }}</span>
                            @if ($ticket->sla_due_at)
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ $ticket->sla_due_at->format('d-m H:i') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between text-sm">
                        <span class="text-slate-500">Asignado: {{ $ticket->assignee?->name ?? 'Sin asignar' }}</span>
                        @can('update', $ticket)
                            <button wire:click="edit({{ $ticket->id }})" class="font-semibold text-cyan-700">Editar</button>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-5">{{ $tickets->links() }}</div>
    </section>
</div>
