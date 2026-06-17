<div class="grid gap-6 xl:grid-cols-[minmax(0,420px)_1fr]">
    <section class="form-panel">
        <div class="border-b border-border-soft pb-5">
            <p class="page-eyebrow">Mantenimiento</p>
            <h1 class="page-title mt-2 text-xl">{{ $editingId ? 'Editar orden' : 'Nueva orden' }}</h1>
            <p class="page-subtitle">Programa trabajos correctivos o preventivos.</p>
        </div>

        <form wire:submit="save" class="mt-6 space-y-4">
            <div>
                <label>Ticket relacionado</label>
                <select wire:model="form.ticket_id">
                    <option value="">Sin ticket</option>
                    @foreach ($tickets as $ticket)
                        <option value="{{ $ticket->id }}">{{ $ticket->folio }} · {{ $ticket->title }}</option>
                    @endforeach
                </select>
            </div>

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
                <label>Resumen<span class="required-mark">*</span></label>
                <input wire:model="form.summary" placeholder="Descripción breve del trabajo">
                @error('form.summary') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label>Tipo</label>
                    <select wire:model="form.type">
                        @foreach ($types as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Estado</label>
                    <select wire:model="form.status">
                        @foreach ($statuses as $orderStatus)
                            <option value="{{ $orderStatus }}">{{ $orderStatus }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label>Técnico</label>
                <select wire:model="form.assigned_to">
                    <option value="">Sin asignar</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Programación</label>
                <input type="datetime-local" wire:model="form.scheduled_at">
            </div>

            <div>
                <label>Notas de resolución</label>
                <textarea wire:model="form.resolution_notes" rows="3" placeholder="Detalle de cierre o hallazgos"></textarea>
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
        <h2 class="text-xl font-bold">Órdenes de trabajo</h2>
        <p class="page-subtitle">Seguimiento de ejecución y asignación.</p>

        <div class="mt-5 overflow-x-auto">
            <table class="data-table min-w-[640px]">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Activo</th>
                        <th>Técnico</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($workOrders as $workOrder)
                        <tr>
                            <td>
                                <p class="font-semibold">{{ $workOrder->folio }}</p>
                                <p class="text-xs text-text-tertiary">{{ $workOrder->summary }}</p>
                            </td>
                            <td>{{ $workOrder->asset?->name ?? '-' }}</td>
                            <td>{{ $workOrder->assignee?->name ?? '-' }}</td>
                            <td><span class="badge-brand">{{ $workOrder->status }}</span></td>
                            <td class="text-right">
                                @can('update', $workOrder)
                                    <button wire:click="edit({{ $workOrder->id }})" class="btn-ghost">Editar</button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $workOrders->links() }}</div>
    </section>
</div>
