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
<body data-authenticated="false" class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <section class="w-full max-w-md rounded-3xl border border-white/10 bg-white/10 p-8 shadow-2xl backdrop-blur">
            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-cyan-300">AMS GES</p>
                <h1 class="mt-3 text-3xl font-bold">Gestión integral de activos</h1>
                <p class="mt-2 text-sm text-slate-300">Acceso seguro con verificación por correo y trazabilidad operacional.</p>
            </div>

            {{ $slot }}
        </section>
    </main>
    @livewireScripts
</body>
</html>
