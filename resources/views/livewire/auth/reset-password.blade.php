<div>
    <div class="mb-8 hidden lg:block">
        <p class="page-eyebrow">Seguridad</p>
        <h1 class="page-title mt-2 text-2xl">Nueva contraseña</h1>
        <p class="page-subtitle">Define una contraseña segura para tu cuenta.</p>
    </div>

    <form wire:submit="resetPassword" class="space-y-5">
        <div>
            <label for="email">Correo</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" class="auth-input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password">Nueva contraseña</label>
            <input id="password" type="password" wire:model="password" autocomplete="new-password" class="auth-input">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" class="auth-input">
        </div>

        <button type="submit" class="btn-primary w-full py-3">Actualizar contraseña</button>
    </form>
</div>
