<div class="space-y-6">
    <div class="rounded-2xl border border-cyan-300/20 bg-cyan-300/10 p-4 text-sm text-cyan-100">
        Enviamos un código de 6 dígitos a tu correo. Debes validar la cuenta antes de ingresar al AMS.
    </div>

    @if (session('status'))
        <div class="rounded-2xl border border-emerald-300/20 bg-emerald-300/10 p-4 text-sm text-emerald-100">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="verify" class="space-y-5">
        <div>
            <label class="text-sm font-medium text-slate-200" for="code">Código</label>
            <input id="code" type="text" wire:model="code" inputmode="numeric" maxlength="6" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-center text-2xl tracking-[0.5em] text-white outline-none ring-cyan-300 focus:ring">
            @error('code') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
        </div>

        <button class="w-full rounded-xl bg-cyan-300 px-4 py-3 font-bold text-slate-950 hover:bg-cyan-200">Verificar cuenta</button>
    </form>

    <button wire:click="resend" class="w-full rounded-xl border border-white/10 px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10">
        Reenviar código
    </button>
</div>
