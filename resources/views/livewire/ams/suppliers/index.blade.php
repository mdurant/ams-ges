<div class="grid gap-6 xl:grid-cols-[minmax(0,420px)_1fr]">
    <section class="form-panel">
        <div class="border-b border-border-soft pb-5">
            <p class="page-eyebrow">Compras</p>
            <h1 class="page-title mt-2 text-xl">{{ $editingId ? 'Editar proveedor' : 'Nuevo proveedor' }}</h1>
            <p class="page-subtitle">Datos de contacto y estado comercial.</p>
        </div>

        <form wire:submit="save" class="mt-6 space-y-4">
            <div>
                <label>Razón social<span class="required-mark">*</span></label>
                <input wire:model="form.name" placeholder="Nombre del proveedor">
                @error('form.name') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>RUT/Tax ID</label>
                <input wire:model="form.tax_id" placeholder="Identificador fiscal">
            </div>
            <div>
                <label>Contacto</label>
                <input wire:model="form.contact_name" placeholder="Persona de contacto">
            </div>
            <div>
                <label>Correo</label>
                <input wire:model="form.email" type="email" placeholder="correo@proveedor.com">
            </div>
            <div>
                <label>Teléfono</label>
                <input wire:model="form.phone" placeholder="+56 9 ...">
            </div>
            <label class="flex items-center gap-3 text-sm text-text-secondary">
                <input type="checkbox" wire:model="form.is_active" class="rounded border-border-strong text-brand-500 focus:ring-brand-500">
                Proveedor activo
            </label>
            <div class="flex flex-col gap-3 border-t border-border-soft pt-5 sm:flex-row">
                <button type="submit" class="btn-primary">Guardar</button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="btn-secondary">Cancelar</button>
                @endif
            </div>
        </form>
    </section>

    <section class="app-card">
        <h2 class="text-xl font-bold">Proveedores</h2>
        <p class="page-subtitle">Relación con inventario y repuestos.</p>

        <div class="mt-5 overflow-x-auto">
            <table class="data-table min-w-[640px]">
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>Contacto</th>
                        <th>Repuestos</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td>
                                <p class="font-semibold">{{ $supplier->name }}</p>
                                <p class="text-xs text-text-tertiary">{{ $supplier->tax_id }}</p>
                            </td>
                            <td>
                                <p>{{ $supplier->contact_name ?? '-' }}</p>
                                <p class="text-xs text-text-tertiary">{{ $supplier->email }}</p>
                            </td>
                            <td>{{ $supplier->spare_parts_count }}</td>
                            <td>
                                <span @class(['badge', $supplier->is_active ? 'badge-success' : 'badge-neutral'])>
                                    {{ $supplier->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="text-right">
                                <button wire:click="edit({{ $supplier->id }})" class="btn-ghost">Editar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $suppliers->links() }}</div>
    </section>
</div>
