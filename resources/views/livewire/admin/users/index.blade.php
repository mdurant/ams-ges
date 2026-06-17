<div class="grid gap-6 xl:grid-cols-[minmax(0,420px)_1fr]">
    <section class="form-panel">
        <div class="border-b border-border-soft pb-5">
            <p class="page-eyebrow">Administración</p>
            <h1 class="page-title mt-2 text-xl">{{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}</h1>
            <p class="page-subtitle">Gestión de accesos, roles y estado de cuenta.</p>
        </div>

        <form wire:submit="save" class="mt-6 space-y-4">
            <div>
                <label>Nombre<span class="required-mark">*</span></label>
                <input wire:model="form.name">
                @error('form.name') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>Correo<span class="required-mark">*</span></label>
                <input wire:model="form.email" type="email">
                @error('form.email') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>Contraseña</label>
                <input wire:model="form.password" type="password" placeholder="{{ $editingId ? 'Dejar vacío para no cambiar' : '' }}">
                @error('form.password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>Rol</label>
                <select wire:model="form.role">
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-center gap-3 text-sm text-text-secondary">
                <input type="checkbox" wire:model="form.is_active" class="rounded border-border-strong text-brand-500 focus:ring-brand-500">
                Cuenta activa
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
        <h2 class="text-xl font-bold">Usuarios y roles</h2>
        <p class="page-subtitle">Control de acceso al sistema AMS.</p>

        <div class="mt-5 overflow-x-auto">
            <table class="data-table min-w-[720px]">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Verificación</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <p class="font-semibold">{{ $user->name }}</p>
                                <p class="text-xs text-text-tertiary">{{ $user->email }}</p>
                            </td>
                            <td>{{ $user->roles->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>{{ $user->email_verified_at ? $user->email_verified_at->format('d-m-Y') : 'Pendiente' }}</td>
                            <td>
                                <span @class(['badge', $user->is_active ? 'badge-success' : 'badge-neutral'])>
                                    {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="space-x-2 text-right">
                                <button wire:click="edit({{ $user->id }})" class="btn-ghost">Editar</button>
                                @unless ($user->email_verified_at)
                                    <button wire:click="sendVerificationCode({{ $user->id }})" class="btn-ghost text-warning">Enviar OTP</button>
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
