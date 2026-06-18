<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    class="min-h-screen overflow-x-hidden bg-surface text-text-primary antialiased"
    x-data="{ sidebarOpen: false }"
    @keydown.escape.window="sidebarOpen = false"
>
    <div class="min-h-screen lg:flex">
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-text-primary/40 backdrop-blur-sm lg:hidden"
            @click="sidebarOpen = false"
            x-cloak
        ></div>

        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-border-soft bg-surface-elevated transition-transform duration-300 lg:static lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            style="box-shadow: var(--shadow-sidebar);"
        >
            <div class="flex items-center justify-between border-b border-border-soft px-5 py-5">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-500 text-sm font-bold text-white">A</span>
                    <div>
                        <p class="text-base font-bold tracking-tight">AMS GES</p>
                        <p class="text-xs text-text-tertiary">Gestión de activos</p>
                    </div>
                </a>
                <button type="button" class="rounded-lg p-2 text-text-secondary hover:bg-surface lg:hidden" @click="sidebarOpen = false" aria-label="Cerrar menú">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <a href="{{ route('dashboard') }}" wire:navigate @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('dashboard')])>
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Dashboard
                </a>
                @can('assets.view')
                    <a href="{{ route('ams.assets') }}" wire:navigate @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('ams.assets')])>
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        Activos
                    </a>
                @endcan
                @canany(['tickets.view', 'tickets.create'])
                    <a href="{{ route('ams.tickets') }}" wire:navigate @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('ams.tickets')])>
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Tickets
                    </a>
                @endcanany
                @can('work-orders.view')
                    <a href="{{ route('ams.work-orders') }}" wire:navigate @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('ams.work-orders')])>
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Órdenes de trabajo
                    </a>
                @endcan
                @can('inventory.view')
                    <a href="{{ route('ams.inventory') }}" wire:navigate @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('ams.inventory')])>
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                        Inventario
                    </a>
                @endcan
                @can('suppliers.manage')
                    <a href="{{ route('ams.suppliers') }}" wire:navigate @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('ams.suppliers')])>
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Proveedores
                    </a>
                @endcan
                @can('users.manage')
                    <a href="{{ route('admin.users') }}" wire:navigate @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('admin.users')])>
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Usuarios y roles
                    </a>
                @endcan
            </nav>

            <div class="border-t border-border-soft p-4">
                <div class="flex items-center gap-3 rounded-2xl bg-surface p-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-bold text-brand-600">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-text-tertiary">{{ auth()->user()->roles->pluck('name')->join(', ') }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:min-h-0">
            <header class="sticky top-0 z-30 border-b border-border-soft bg-surface-elevated/95 px-[max(1rem,env(safe-area-inset-left))] py-3 backdrop-blur sm:px-6 sm:py-4">
                <div class="flex min-w-0 items-center justify-between gap-2 sm:gap-4">
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <button type="button" class="shrink-0 rounded-xl border border-border-soft p-2.5 text-text-secondary hover:bg-surface lg:hidden" @click="sidebarOpen = true" aria-label="Abrir menú">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div class="min-w-0">
                            <p class="hidden text-xs font-medium text-text-tertiary sm:block">America/Santiago</p>
                            <p class="truncate text-xs font-semibold text-text-primary sm:text-sm">{{ now()->format('d M Y · H:i') }}</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                        <span class="hidden items-center gap-2 rounded-full bg-success-soft px-3 py-1 text-xs font-semibold text-success md:inline-flex">
                            <span class="h-2 w-2 rounded-full bg-success"></span>
                            En línea
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-secondary px-3 py-2 text-xs sm:px-4 sm:text-sm">Salir</button>
                        </form>
                    </div>
                </div>
            </header>

            @if (session('status'))
                <div class="mx-4 mt-4 md:mx-6">
                    <div class="flash-success">{{ session('status') }}</div>
                </div>
            @endif

            <main class="app-main flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>

    <style>[x-cloak] { display: none !important; }</style>
    @livewireScripts
</body>
</html>
