<div class="grid gap-6 xl:grid-cols-[420px_1fr]">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h1 class="text-xl font-bold">{{ $editingId ? 'Editar orden' : 'Nueva orden' }}</h1>
        <form wire:submit="save" class="mt-5 space-y-4">
            <div>
                <label class="text-sm font-medium">Ticket relacionado</label>
                <select wire:model="form.ticket_id" class="mt-1 w-full rounded-xl border-slate-300">
                    <option value="">Sin ticket</option>
                    @foreach ($tickets as $ticket)
                        <option value="{{ $ticket->id }}">{{ $ticket->folio }} · {{ $ticket->title }}</option>
                    @endforeach
                </select>
            </div>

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
                <label class="text-sm font-medium">Resumen</label>
                <input wire:model="form.summary" class="mt-1 w-full rounded-xl border-slate-300">
                @error('form.summary') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-medium">Tipo</label>
                    <select wire:model="form.type" class="mt-1 w-full rounded-xl border-slate-300">
                        @foreach ($types as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Estado</label>
                    <select wire:model="form.status" class="mt-1 w-full rounded-xl border-slate-300">
                        @foreach ($statuses as $orderStatus)
                            <option value="{{ $orderStatus }}">{{ $orderStatus }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="text-sm font-medium">Técnico</label>
                <select wire:model="form.assigned_to" class="mt-1 w-full rounded-xl border-slate-300">
                    <option value="">Sin asignar</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Programación</label>
                <input type="datetime-local" wire:model="form.scheduled_at" class="mt-1 w-full rounded-xl border-slate-300">
            </div>

            <textarea wire:model="form.resolution_notes" rows="3" placeholder="Notas de resolución" class="w-full rounded-xl border-slate-300"></textarea>

            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-950 px-4 py-2 font-semibold text-white">Guardar</button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="rounded-xl border border-slate-300 px-4 py-2">Cancelar</button>
                @endif
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-xl font-bold">Órdenes de trabajo</h2>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-3">Orden</th>
                        <th>Activo</th>
                        <th>Técnico</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($workOrders as $workOrder)
                        <tr>
                            <td class="py-3">
                                <p class="font-semibold">{{ $workOrder->folio }}</p>
                                <p class="text-xs text-slate-500">{{ $workOrder->summary }}</p>
                            </td>
                            <td>{{ $workOrder->asset?->name ?? '-' }}</td>
                            <td>{{ $workOrder->assignee?->name ?? '-' }}</td>
                            <td><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ $workOrder->status }}</span></td>
                            <td class="text-right">
                                @can('update', $workOrder)
                                    <button wire:click="edit({{ $workOrder->id }})" class="font-semibold text-cyan-700">Editar</button>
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
