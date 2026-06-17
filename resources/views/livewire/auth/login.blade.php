<div>
    <div class="mb-8 hidden lg:block">
        <p class="page-eyebrow">Acceso</p>
        <h1 class="page-title mt-2 text-2xl">Iniciar sesión</h1>
        <p class="page-subtitle">Ingresa con tu correo corporativo para continuar.</p>
    </div>

    <form wire:submit="authenticate" class="space-y-5">
        <div>
            <label for="email">Correo</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" class="auth-input" placeholder="nombre@empresa.com">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password">Contraseña</label>
            <input id="password" type="password" wire:model="password" autocomplete="current-password" class="auth-input" placeholder="••••••••">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-3 text-sm text-text-secondary">
            <input type="checkbox" wire:model="remember" class="rounded border-border-strong text-brand-500 focus:ring-brand-500">
            Mantener sesión iniciada
        </label>

        <button type="submit" class="btn-primary w-full py-3">Ingresar</button>

        <div class="flex flex-col gap-2 text-center text-sm text-text-secondary sm:flex-row sm:justify-between">
            <a href="{{ route('password.request') }}" wire:navigate class="font-medium text-brand-600 hover:text-brand-700">Olvidé mi contraseña</a>
            <a href="{{ route('register') }}" wire:navigate class="font-medium text-brand-600 hover:text-brand-700">Crear cuenta</a>
        </div>
    </form>
</div>
