<div class="space-y-6">
    <header class="page-header">
        <div>
            <p class="page-eyebrow">Almacén</p>
            <h1 class="page-title">Inventario</h1>
            <p class="page-subtitle">Repuestos, stock mínimo y movimientos vinculados a órdenes.</p>
        </div>
    </header>

    <section class="grid gap-6 xl:grid-cols-2">
        <form wire:submit="savePart" class="app-card">
            <h2 class="text-xl font-bold">Nuevo repuesto</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <input wire:model="partForm.sku" placeholder="SKU">
                <input wire:model="partForm.name" placeholder="Nombre">
                <select wire:model="partForm.supplier_id">
                    <option value="">Sin proveedor</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
                <input wire:model="partForm.unit_cost" type="number" min="0" placeholder="Costo">
                <input wire:model="partForm.stock_current" type="number" min="0" placeholder="Stock actual">
                <input wire:model="partForm.stock_min" type="number" min="0" placeholder="Stock mínimo">
            </div>
            @error('partForm.sku') <p class="field-error mt-2">{{ $message }}</p> @enderror
            <button type="submit" class="btn-primary mt-5">Crear repuesto</button>
        </form>

        <form wire:submit="saveMovement" class="app-card">
            <h2 class="text-xl font-bold">Movimiento de stock</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <select wire:model="movementForm.spare_part_id">
                    <option value="">Repuesto</option>
                    @foreach ($parts as $part)
                        <option value="{{ $part->id }}">{{ $part->sku }} · {{ $part->name }}</option>
                    @endforeach
                </select>
                <select wire:model="movementForm.type">
                    @foreach ($movementTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
                <input wire:model="movementForm.quantity" type="number" min="1" placeholder="Cantidad">
                <select wire:model="movementForm.work_order_id">
                    <option value="">Sin orden</option>
                    @foreach ($workOrders as $workOrder)
                        <option value="{{ $workOrder->id }}">{{ $workOrder->folio }}</option>
                    @endforeach
                </select>
            </div>
            <textarea wire:model="movementForm.notes" rows="2" placeholder="Notas" class="mt-4"></textarea>
            @error('movementForm.quantity') <p class="field-error mt-2">{{ $message }}</p> @enderror
            <button type="submit" class="btn-primary mt-5">Registrar movimiento</button>
        </form>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1fr_minmax(0,420px)]">
        <article class="app-card">
            <h2 class="text-xl font-bold">Repuestos</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="data-table min-w-[560px]">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Proveedor</th>
                            <th>Stock</th>
                            <th>Costo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($parts as $part)
                            <tr>
                                <td>
                                    <p class="font-semibold">{{ $part->sku }}</p>
                                    <p class="text-xs text-text-tertiary">{{ $part->name }}</p>
                                </td>
                                <td>{{ $part->supplier?->name ?? '-' }}</td>
                                <td>
                                    <span @class(['badge', $part->isBelowMinimum() ? 'badge-danger' : 'badge-success'])>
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

        <article class="app-card">
            <h2 class="text-xl font-bold">Movimientos recientes</h2>
            <div class="mt-5 space-y-3">
                @foreach ($movements as $movement)
                    <div class="list-item">
                        <p class="font-semibold">{{ $movement->sparePart->sku }} · {{ $movement->type }} {{ $movement->quantity }}</p>
                        <p class="mt-1 text-xs text-text-tertiary">{{ $movement->user?->name ?? 'Sistema' }} · {{ $movement->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                @endforeach
            </div>
        </article>
    </section>
</div>
