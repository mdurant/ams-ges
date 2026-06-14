<div class="space-y-6">
    <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-950">Dashboard AMS</h1>
            <p class="text-slate-600">Visión operacional de activos, tickets, SLA, órdenes e inventario.</p>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-6">
        @foreach ($metrics as $label => $value)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ Str::headline($label) }}</p>
                <p class="mt-3 text-3xl font-bold text-slate-950">{{ $value }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold">Tickets recientes</h2>
            <div class="mt-4 space-y-3">
                @forelse ($tickets as $ticket)
                    <div class="rounded-xl border border-slate-100 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold">{{ $ticket->folio }} · {{ $ticket->title }}</p>
                                <p class="text-sm text-slate-500">{{ $ticket->asset?->name ?? 'Sin activo' }} · {{ $ticket->assignee?->name ?? 'Sin asignar' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ $ticket->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aún no hay tickets.</p>
                @endforelse
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold">Órdenes activas</h2>
            <div class="mt-4 space-y-3">
                @forelse ($workOrders as $workOrder)
                    <div class="rounded-xl border border-slate-100 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold">{{ $workOrder->folio }} · {{ $workOrder->summary }}</p>
                                <p class="text-sm text-slate-500">{{ $workOrder->asset?->name ?? 'Sin activo' }} · {{ $workOrder->assignee?->name ?? 'Sin asignar' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ $workOrder->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aún no hay órdenes.</p>
                @endforelse
            </div>
        </article>
    </section>
</div>
