<form wire:submit="sendResetLink" class="space-y-5">
    @if (session('status'))
        <div class="rounded-2xl border border-emerald-300/20 bg-emerald-300/10 p-4 text-sm text-emerald-100">
            {{ session('status') }}
        </div>
    @endif

    <p class="text-sm text-slate-300">Ingresa tu correo y enviaremos un enlace seguro para restablecer la contraseña.</p>

    <div>
        <label class="text-sm font-medium text-slate-200" for="email">Correo</label>
        <input id="email" type="email" wire:model="email" autocomplete="email" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-white outline-none ring-cyan-300 focus:ring">
        @error('email') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
    </div>

    <button class="w-full rounded-xl bg-cyan-300 px-4 py-3 font-bold text-slate-950 hover:bg-cyan-200">Enviar enlace</button>
    <a href="{{ route('login') }}" wire:navigate class="block text-center text-sm text-slate-300 hover:text-white">Volver al login</a>
</form>
