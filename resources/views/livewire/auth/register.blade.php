<div>
    <div class="mb-8 hidden lg:block">
        <p class="page-eyebrow">Registro</p>
        <h1 class="page-title mt-2 text-2xl">Crear cuenta</h1>
        <p class="page-subtitle">Completa tus datos para activar el acceso al AMS.</p>
    </div>

    <form wire:submit="register" class="space-y-5">
        <div>
            <label for="name">Nombre</label>
            <input id="name" type="text" wire:model="name" autocomplete="name" class="auth-input">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email">Correo</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" class="auth-input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password">Contraseña</label>
            <input id="password" type="password" wire:model="password" autocomplete="new-password" class="auth-input">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" class="auth-input">
        </div>

        <button type="submit" class="btn-primary w-full py-3">Crear cuenta</button>

        <p class="text-center text-sm text-text-secondary">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" wire:navigate class="font-semibold text-brand-600 hover:text-brand-700">Ingresa aquí</a>
        </p>
    </form>
</div>
