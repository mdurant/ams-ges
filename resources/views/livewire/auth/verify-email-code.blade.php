<div>
    <div class="mb-8 hidden lg:block">
        <p class="page-eyebrow">Verificación</p>
        <h1 class="page-title mt-2 text-2xl">Validar cuenta</h1>
        <p class="page-subtitle">Ingresa el código de 6 dígitos enviado a tu correo.</p>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl border border-brand-100 bg-brand-50 p-4 text-sm text-brand-700">
            Enviamos un código de 6 dígitos a tu correo. Debes validar la cuenta antes de ingresar al AMS.
        </div>

        @if (session('status'))
            <div class="flash-success">{{ session('status') }}</div>
        @endif

        <form wire:submit="verify" class="space-y-5">
            <div>
                <label for="code">Código</label>
                <input id="code" type="text" wire:model="code" inputmode="numeric" maxlength="6" class="auth-input text-center text-2xl tracking-[0.5em]">
                @error('code') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary w-full py-3">Verificar cuenta</button>
        </form>

        <button wire:click="resend" class="btn-secondary w-full">Reenviar código</button>
    </div>
</div>
