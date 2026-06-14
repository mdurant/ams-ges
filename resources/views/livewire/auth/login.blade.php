<form wire:submit="authenticate" class="space-y-5">
    <div>
        <label class="text-sm font-medium text-slate-200" for="email">Correo</label>
        <input id="email" type="email" wire:model="email" autocomplete="email" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-white outline-none ring-cyan-300 focus:ring">
        @error('email') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-200" for="password">Contraseña</label>
        <input id="password" type="password" wire:model="password" autocomplete="current-password" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-white outline-none ring-cyan-300 focus:ring">
        @error('password') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-3 text-sm text-slate-300">
        <input type="checkbox" wire:model="remember" class="rounded border-white/20 bg-white/10">
        Mantener sesión iniciada
    </label>

    <button class="w-full rounded-xl bg-cyan-300 px-4 py-3 font-bold text-slate-950 hover:bg-cyan-200">Ingresar</button>

    <div class="flex justify-between text-sm text-slate-300">
        <a href="{{ route('password.request') }}" wire:navigate class="hover:text-white">Olvidé mi contraseña</a>
        <a href="{{ route('register') }}" wire:navigate class="hover:text-white">Crear cuenta</a>
    </div>
</form>
