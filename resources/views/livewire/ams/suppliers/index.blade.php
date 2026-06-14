<div class="grid gap-6 xl:grid-cols-[420px_1fr]">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h1 class="text-xl font-bold">{{ $editingId ? 'Editar proveedor' : 'Nuevo proveedor' }}</h1>
        <form wire:submit="save" class="mt-5 space-y-4">
            <input wire:model="form.name" placeholder="Razón social" class="w-full rounded-xl border-slate-300">
            @error('form.name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            <input wire:model="form.tax_id" placeholder="RUT/Tax ID" class="w-full rounded-xl border-slate-300">
            <input wire:model="form.contact_name" placeholder="Contacto" class="w-full rounded-xl border-slate-300">
            <input wire:model="form.email" type="email" placeholder="Correo" class="w-full rounded-xl border-slate-300">
            <input wire:model="form.phone" placeholder="Teléfono" class="w-full rounded-xl border-slate-300">
            <label class="flex items-center gap-3 text-sm">
                <input type="checkbox" wire:model="form.is_active" class="rounded border-slate-300">
                Proveedor activo
            </label>
            <div class="flex gap-3">
                <button class="rounded-xl bg-slate-950 px-4 py-2 font-semibold text-white">Guardar</button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="rounded-xl border border-slate-300 px-4 py-2">Cancelar</button>
                @endif
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-xl font-bold">Proveedores</h2>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-3">Proveedor</th>
                        <th>Contacto</th>
                        <th>Repuestos</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td class="py-3">
                                <p class="font-semibold">{{ $supplier->name }}</p>
                                <p class="text-xs text-slate-500">{{ $supplier->tax_id }}</p>
                            </td>
                            <td>
                                <p>{{ $supplier->contact_name ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $supplier->email }}</p>
                            </td>
                            <td>{{ $supplier->spare_parts_count }}</td>
                            <td>{{ $supplier->is_active ? 'Activo' : 'Inactivo' }}</td>
                            <td class="text-right"><button wire:click="edit({{ $supplier->id }})" class="font-semibold text-cyan-700">Editar</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $suppliers->links() }}</div>
    </section>
</div>
