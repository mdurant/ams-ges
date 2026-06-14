<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-950">Inventario</h1>
        <p class="text-slate-600">Repuestos, stock mínimo y movimientos vinculados a órdenes.</p>
    </div>

    <section class="grid gap-6 xl:grid-cols-2">
        <form wire:submit="savePart" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold">Nuevo repuesto</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <input wire:model="partForm.sku" placeholder="SKU" class="rounded-xl border-slate-300">
                <input wire:model="partForm.name" placeholder="Nombre" class="rounded-xl border-slate-300">
                <select wire:model="partForm.supplier_id" class="rounded-xl border-slate-300">
                    <option value="">Sin proveedor</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
                <input wire:model="partForm.unit_cost" type="number" min="0" placeholder="Costo" class="rounded-xl border-slate-300">
                <input wire:model="partForm.stock_current" type="number" min="0" placeholder="Stock actual" class="rounded-xl border-slate-300">
                <input wire:model="partForm.stock_min" type="number" min="0" placeholder="Stock mínimo" class="rounded-xl border-slate-300">
            </div>
            @error('partForm.sku') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            <button class="mt-5 rounded-xl bg-slate-950 px-4 py-2 font-semibold text-white">Crear repuesto</button>
        </form>

        <form wire:submit="saveMovement" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold">Movimiento de stock</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <select wire:model="movementForm.spare_part_id" class="rounded-xl border-slate-300">
                    <option value="">Repuesto</option>
                    @foreach ($parts as $part)
                        <option value="{{ $part->id }}">{{ $part->sku }} · {{ $part->name }}</option>
                    @endforeach
                </select>
                <select wire:model="movementForm.type" class="rounded-xl border-slate-300">
                    @foreach ($movementTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
                <input wire:model="movementForm.quantity" type="number" min="1" class="rounded-xl border-slate-300">
                <select wire:model="movementForm.work_order_id" class="rounded-xl border-slate-300">
                    <option value="">Sin orden</option>
                    @foreach ($workOrders as $workOrder)
                        <option value="{{ $workOrder->id }}">{{ $workOrder->folio }}</option>
                    @endforeach
                </select>
            </div>
            <textarea wire:model="movementForm.notes" rows="2" placeholder="Notas" class="mt-4 w-full rounded-xl border-slate-300"></textarea>
            @error('movementForm.quantity') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            <button class="mt-5 rounded-xl bg-slate-950 px-4 py-2 font-semibold text-white">Registrar movimiento</button>
        </form>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1fr_420px]">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold">Repuestos</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-3">SKU</th>
                            <th>Proveedor</th>
                            <th>Stock</th>
                            <th>Costo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($parts as $part)
                            <tr>
                                <td class="py-3">
                                    <p class="font-semibold">{{ $part->sku }}</p>
                                    <p class="text-xs text-slate-500">{{ $part->name }}</p>
                                </td>
                                <td>{{ $part->supplier?->name ?? '-' }}</td>
                                <td>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $part->isBelowMinimum() ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $part->stock_current }} / min {{ $part->stock_min }}
                                    </span>
                                </td>
                                <td>${{ number_format((float) $part->unit_cost, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $parts->links() }}</div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold">Movimientos recientes</h2>
            <div class="mt-5 space-y-3">
                @foreach ($movements as $movement)
                    <div class="rounded-xl border border-slate-100 p-3">
                        <p class="font-semibold">{{ $movement->sparePart->sku }} · {{ $movement->type }} {{ $movement->quantity }}</p>
                        <p class="text-xs text-slate-500">{{ $movement->user?->name ?? 'Sistema' }} · {{ $movement->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                @endforeach
            </div>
        </article>
    </section>
</div>
