<form wire:submit="register" class="space-y-5">
    <div>
        <label class="text-sm font-medium text-slate-200" for="name">Nombre</label>
        <input id="name" type="text" wire:model="name" autocomplete="name" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-white outline-none ring-cyan-300 focus:ring">
        @error('name') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-200" for="email">Correo</label>
        <input id="email" type="email" wire:model="email" autocomplete="email" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-white outline-none ring-cyan-300 focus:ring">
        @error('email') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-200" for="password">Contraseña</label>
        <input id="password" type="password" wire:model="password" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-white outline-none ring-cyan-300 focus:ring">
        @error('password') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-200" for="password_confirmation">Confirmar contraseña</label>
        <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-white outline-none ring-cyan-300 focus:ring">
    </div>

    <button class="w-full rounded-xl bg-cyan-300 px-4 py-3 font-bold text-slate-950 hover:bg-cyan-200">Crear cuenta</button>

    <p class="text-center text-sm text-slate-300">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" wire:navigate class="font-semibold hover:text-white">Ingresa aquí</a>
    </p>
</form>
