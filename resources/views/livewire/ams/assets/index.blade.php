@php
    $statusLabels = [
        'active' => 'Activo',
        'maintenance' => 'En mantenimiento',
        'retired' => 'Retirado',
        'lost' => 'Extraviado',
    ];

    $criticalityLabels = [
        'low' => 'Baja',
        'medium' => 'Media',
        'high' => 'Alta',
        'critical' => 'Crítica',
    ];
@endphp

<div class="grid gap-6 xl:grid-cols-[480px_1fr]">
    <section class="form-panel">
        <div class="border-b border-slate-200 pb-5">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-cyan-700">Catálogo AMS</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-950">{{ $editingId ? 'Editar activo' : 'Nuevo activo' }}</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                Registra primero la identificación del activo. Luego asigna ubicación, responsable y criticidad para activar el seguimiento operacional.
            </p>
        </div>

        <form wire:submit="save" class="mt-6 space-y-5">
            <div class="form-section space-y-4">
                <div>
                    <h2 class="font-bold text-slate-900">1. Identificación</h2>
                    <p class="text-sm text-slate-600">Datos mínimos para reconocer el activo en inventario, reportes y tickets.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="asset-code">Código<span class="required-mark">*</span></label>
                        <input id="asset-code" wire:model="form.code" placeholder="Ej: AMS-0001" autocomplete="off">
                        <p class="field-hint">Debe ser único. Se usará en búsquedas, tickets y órdenes.</p>
                        @error('form.code') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="asset-serial">Serie</label>
                        <input id="asset-serial" wire:model="form.serial_number" placeholder="Ej: SN-2026-001" autocomplete="off">
                        <p class="field-hint">Opcional, útil para garantías y soporte externo.</p>
                    </div>
                </div>

                <div>
                    <label for="asset-name">Nombre del activo<span class="required-mark">*</span></label>
                    <input id="asset-name" wire:model="form.name" placeholder="Ej: Compresor principal planta norte" autocomplete="off">
                    <p class="field-hint">Usa un nombre descriptivo que cualquier operador pueda identificar.</p>
                    @error('form.name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-section space-y-4">
                <div>
                    <h2 class="font-bold text-slate-900">2. Clasificación y ubicación</h2>
                    <p class="text-sm text-slate-600">Define dónde está el activo y a qué grupo pertenece.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="asset-category">Categoría</label>
                        <select id="asset-category" wire:model="form.asset_category_id">
                            <option value="">Seleccionar categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <p class="field-hint">Agrupa activos similares para reportes y mantenimiento.</p>
                    </div>
                    <div>
                        <label for="asset-location">Ubicación</label>
                        <select id="asset-location" wire:model="form.location_id">
                            <option value="">Seleccionar ubicación</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                            @endforeach
                        </select>
                        <p class="field-hint">Indica la sede, planta o área donde se encuentra.</p>
                    </div>
                </div>

                <div>
                    <label for="asset-assignee">Responsable</label>
                    <select id="asset-assignee" wire:model="form.assigned_to">
                        <option value="">Seleccionar responsable</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <p class="field-hint">Persona encargada de seguimiento, reportes o custodia.</p>
                </div>
            </div>

            <div class="form-section space-y-4">
                <div>
                    <h2 class="font-bold text-slate-900">3. Estado operacional</h2>
                    <p class="text-sm text-slate-600">Estos valores impactan prioridades, dashboards y SLA.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="asset-status">Estado<span class="required-mark">*</span></label>
                        <select id="asset-status" wire:model="form.status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}">{{ $statusLabels[$status] ?? Str::headline($status) }}</option>
                            @endforeach
                        </select>
                        <p class="field-hint">Usa mantenimiento o retirado cuando no esté operativo.</p>
                    </div>
                    <div>
                        <label for="asset-criticality">Criticidad<span class="required-mark">*</span></label>
                        <select id="asset-criticality" wire:model="form.criticality">
                            @foreach ($criticalities as $criticality)
                                <option value="{{ $criticality }}">{{ $criticalityLabels[$criticality] ?? Str::headline($criticality) }}</option>
                            @endforeach
                        </select>
                        <p class="field-hint">Marca crítica si una falla detiene operaciones o afecta seguridad.</p>
                    </div>
                </div>

                <div>
                    <label for="asset-notes">Notas operacionales</label>
                    <textarea id="asset-notes" wire:model="form.notes" rows="4" placeholder="Ej: Condiciones especiales, historial relevante, recomendaciones de mantenimiento."></textarea>
                </div>
            </div>

            <div class="sticky bottom-0 -mx-6 -mb-6 flex flex-col gap-3 border-t border-slate-200 bg-white/95 p-6 backdrop-blur sm:flex-row">
                <button class="primary-action">{{ $editingId ? 'Guardar cambios' : 'Crear activo' }}</button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="secondary-action">Cancelar edición</button>
                @endif
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-bold">Activos</h2>
                <p class="text-sm text-slate-500">Catálogo y ciclo de vida de activos.</p>
            </div>
            <input wire:model.live.debounce.400ms="search" placeholder="Buscar activo..." class="rounded-xl border-slate-300">
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-3">Activo</th>
                        <th>Ubicación</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($assets as $asset)
                        <tr>
                            <td class="py-3">
                                <p class="font-semibold">{{ $asset->code }} · {{ $asset->name }}</p>
                                <p class="text-xs text-slate-500">{{ $asset->category?->name }} · {{ $asset->criticality }}</p>
                            </td>
                            <td>{{ $asset->location?->name ?? '-' }}</td>
                            <td>{{ $asset->assignee?->name ?? '-' }}</td>
                            <td><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ $asset->status }}</span></td>
                            <td class="space-x-2 text-right">
                                <button wire:click="edit({{ $asset->id }})" class="text-sm font-semibold text-cyan-700">Editar</button>
                                @can('delete', $asset)
                                    <button wire:click="delete({{ $asset->id }})" wire:confirm="¿Dar de baja este activo?" class="text-sm font-semibold text-rose-700">Baja</button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $assets->links() }}</div>
    </section>
</div>
