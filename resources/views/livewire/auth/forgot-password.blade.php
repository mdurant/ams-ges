<div>
    <div class="mb-8 hidden lg:block">
        <p class="page-eyebrow">Recuperación</p>
        <h1 class="page-title mt-2 text-2xl">Restablecer acceso</h1>
        <p class="page-subtitle">Te enviaremos un enlace seguro a tu correo.</p>
    </div>

    <form wire:submit="sendResetLink" class="space-y-5">
        @if (session('status'))
            <div class="flash-success">{{ session('status') }}</div>
        @endif

        <p class="text-sm text-text-secondary">Ingresa tu correo y enviaremos un enlace para restablecer la contraseña.</p>

        <div>
            <label for="email">Correo</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" class="auth-input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full py-3">Enviar enlace</button>
        <a href="{{ route('login') }}" wire:navigate class="block text-center text-sm font-medium text-brand-600 hover:text-brand-700">Volver al login</a>
    </form>
</div>
