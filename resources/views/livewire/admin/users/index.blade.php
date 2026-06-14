<div class="grid gap-6 xl:grid-cols-[420px_1fr]">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h1 class="text-xl font-bold">{{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}</h1>
        <form wire:submit="save" class="mt-5 space-y-4">
            <div>
                <label class="text-sm font-medium">Nombre</label>
                <input wire:model="form.name" class="mt-1 w-full rounded-xl border-slate-300">
                @error('form.name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Correo</label>
                <input wire:model="form.email" type="email" class="mt-1 w-full rounded-xl border-slate-300">
                @error('form.email') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Contraseña</label>
                <input wire:model="form.password" type="password" class="mt-1 w-full rounded-xl border-slate-300">
                @error('form.password') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Rol</label>
                <select wire:model="form.role" class="mt-1 w-full rounded-xl border-slate-300">
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-center gap-3 text-sm">
                <input type="checkbox" wire:model="form.is_active" class="rounded border-slate-300">
                Cuenta activa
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
        <h2 class="text-xl font-bold">Usuarios y roles</h2>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-3">Usuario</th>
                        <th>Rol</th>
                        <th>Verificación</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr>
                            <td class="py-3">
                                <p class="font-semibold">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td>{{ $user->roles->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>{{ $user->email_verified_at ? $user->email_verified_at->format('d-m-Y') : 'Pendiente' }}</td>
                            <td>{{ $user->is_active ? 'Activo' : 'Inactivo' }}</td>
                            <td class="space-x-2 text-right">
                                <button wire:click="edit({{ $user->id }})" class="font-semibold text-cyan-700">Editar</button>
                                @unless ($user->email_verified_at)
                                    <button wire:click="sendVerificationCode({{ $user->id }})" class="font-semibold text-amber-700">Enviar OTP</button>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $users->links() }}</div>
    </section>
</div>
