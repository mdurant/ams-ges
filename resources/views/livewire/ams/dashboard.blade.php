<div class="space-y-6">
    <header class="page-header">
        <div>
            <p class="page-eyebrow">Resumen operacional</p>
            <h1 class="page-title">Dashboard AMS</h1>
            <p class="page-subtitle">Visión de activos, tickets, SLA, órdenes e inventario en un solo lugar.</p>
        </div>
    </header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
        @foreach ($metrics as $label => $value)
            <article class="metric-card">
                <p class="metric-label">{{ Str::headline($label) }}</p>
                <p class="metric-value">{{ $value }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <article class="app-card">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold">Tickets recientes</h2>
                @canany(['tickets.view', 'tickets.create'])
                    <a href="{{ route('ams.tickets') }}" wire:navigate class="btn-ghost">Ver todos</a>
                @endcanany
            </div>
            <div class="space-y-3">
                @forelse ($tickets as $ticket)
                    <div class="list-item">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-text-primary">{{ $ticket->folio }} · {{ $ticket->title }}</p>
                                <p class="mt-1 text-sm text-text-secondary">{{ $ticket->asset?->name ?? 'Sin activo' }} · {{ $ticket->assignee?->name ?? 'Sin asignar' }}</p>
                            </div>
                            <span class="badge-brand shrink-0">{{ $ticket->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-text-secondary">Aún no hay tickets.</p>
                @endforelse
            </div>
        </article>

        <article class="app-card">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold">Órdenes activas</h2>
                @can('work-orders.view')
                    <a href="{{ route('ams.work-orders') }}" wire:navigate class="btn-ghost">Ver todas</a>
                @endcan
            </div>
            <div class="space-y-3">
                @forelse ($workOrders as $workOrder)
                    <div class="list-item">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-text-primary">{{ $workOrder->folio }} · {{ $workOrder->summary }}</p>
                                <p class="mt-1 text-sm text-text-secondary">{{ $workOrder->asset?->name ?? 'Sin activo' }} · {{ $workOrder->assignee?->name ?? 'Sin asignar' }}</p>
                            </div>
                            <span class="badge-neutral shrink-0">{{ $workOrder->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-text-secondary">Aún no hay órdenes.</p>
                @endforelse
            </div>
        </article>
    </section>
</div>
