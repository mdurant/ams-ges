<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    data-authenticated="true"
    data-user-id="{{ auth()->id() }}"
    data-can-listen-tickets="{{ auth()->user()->can('tickets.view') ? 'true' : 'false' }}"
    data-can-listen-assets="{{ auth()->user()->can('assets.view') ? 'true' : 'false' }}"
    data-can-listen-work-orders="{{ auth()->user()->can('work-orders.view') ? 'true' : 'false' }}"
    data-can-listen-inventory="{{ auth()->user()->can('inventory.view') ? 'true' : 'false' }}"
    data-can-listen-suppliers="{{ auth()->user()->can('suppliers.manage') || auth()->user()->can('inventory.view') ? 'true' : 'false' }}"
    data-can-listen-users="{{ auth()->user()->can('users.manage') || auth()->user()->can('assets.view') || auth()->user()->can('tickets.view') || auth()->user()->can('tickets.create') || auth()->user()->can('work-orders.view') ? 'true' : 'false' }}"
    class="min-h-screen bg-slate-100 text-slate-900 antialiased"
>
    <div class="min-h-screen lg:flex">
        <aside class="border-b border-slate-200 bg-slate-950 text-white lg:min-h-screen lg:w-72 lg:border-b-0">
            <div class="flex items-center justify-between px-6 py-5">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold tracking-wide">AMS GES</a>
                <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs text-emerald-200">online</span>
            </div>

            <nav class="space-y-1 px-4 pb-6 text-sm">
                <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('dashboard') }}" wire:navigate>Dashboard</a>
                @can('assets.view')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('ams.assets') }}" wire:navigate>Activos</a>
                @endcan
                @canany(['tickets.view', 'tickets.create'])
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('ams.tickets') }}" wire:navigate>Tickets</a>
                @endcanany
                @can('work-orders.view')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('ams.work-orders') }}" wire:navigate>Órdenes de trabajo</a>
                @endcan
                @can('inventory.view')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('ams.inventory') }}" wire:navigate>Inventario</a>
                @endcan
                @can('suppliers.manage')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('ams.suppliers') }}" wire:navigate>Proveedores</a>
                @endcan
                @can('users.manage')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.users') }}" wire:navigate>Usuarios y roles</a>
                @endcan
            </nav>
        </aside>

        <div class="flex-1">
            <header class="flex flex-col gap-3 border-b border-slate-200 bg-white px-6 py-4 shadow-sm md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-500">America/Santiago</p>
                    <p class="text-sm text-slate-600">{{ now()->format('d-m-Y H:i') }}</p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->roles->pluck('name')->join(', ') }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Salir</button>
                    </form>
                </div>
            </header>

            @if (session('status'))
                <div class="mx-6 mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
