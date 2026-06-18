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
<body data-authenticated="false" class="min-h-screen overflow-x-hidden bg-surface text-text-primary antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-2">
        <section class="relative hidden overflow-hidden bg-text-primary px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(42,133,255,0.35),transparent_55%)]"></div>
            <div class="relative">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-500 text-sm font-bold">A</span>
                    <div>
                        <p class="text-lg font-bold">AMS GES</p>
                        <p class="text-sm text-white/70">Asset Management System</p>
                    </div>
                </div>
                <h1 class="mt-16 max-w-md text-4xl font-bold leading-tight tracking-tight">Gestión integral de activos, tickets y operaciones.</h1>
                <p class="mt-4 max-w-md text-base leading-7 text-white/70">
                    Acceso seguro con verificación por correo, trazabilidad operacional y sincronización en tiempo real entre equipos.
                </p>
            </div>
            <div class="relative grid gap-4 sm:grid-cols-2">
                <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                    <p class="text-sm font-semibold text-brand-200">Tiempo real</p>
                    <p class="mt-2 text-sm text-white/70">Actualización automática de tickets y métricas sin recargar.</p>
                </article>
                <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                    <p class="text-sm font-semibold text-brand-200">Seguridad</p>
                    <p class="mt-2 text-sm text-white/70">OTP por correo, roles y permisos por módulo.</p>
                </article>
            </div>
        </section>

        <main class="flex min-h-screen items-center justify-center px-[max(1rem,env(safe-area-inset-left))] py-10 sm:px-6">
            <section class="auth-panel">
                <div class="mb-8 lg:hidden">
                    <p class="page-eyebrow">AMS GES</p>
                    <h1 class="page-title mt-2 text-2xl">Bienvenido</h1>
                    <p class="page-subtitle">Ingresa para continuar con la gestión operacional.</p>
                </div>

                {{ $slot }}
            </section>
        </main>
    </div>

    @livewireScripts
</body>
</html>
