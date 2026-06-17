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

<div class="grid gap-6 xl:grid-cols-[minmax(0,480px)_1fr]">
    <section class="form-panel">
        <div class="border-b border-border-soft pb-5">
            <p class="page-eyebrow">Catálogo AMS</p>
            <h1 class="page-title mt-2 text-xl">{{ $editingId ? 'Editar activo' : 'Nuevo activo' }}</h1>
            <p class="page-subtitle">Registra identificación, ubicación, responsable y criticidad.</p>
        </div>

        <form wire:submit="save" class="mt-6 space-y-5">
            <div class="form-section">
                <div>
                    <h2 class="font-bold">1. Identificación</h2>
                    <p class="text-sm text-text-secondary">Datos mínimos para reconocer el activo.</p>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="asset-code">Código<span class="required-mark">*</span></label>
                        <input id="asset-code" wire:model="form.code" placeholder="Ej: AMS-0001" autocomplete="off">
                        @error('form.code') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="asset-serial">Serie</label>
                        <input id="asset-serial" wire:model="form.serial_number" placeholder="Ej: SN-2026-001" autocomplete="off">
                    </div>
                </div>

                <div class="mt-4">
                    <label for="asset-name">Nombre del activo<span class="required-mark">*</span></label>
                    <input id="asset-name" wire:model="form.name" placeholder="Ej: Compresor principal planta norte" autocomplete="off">
                    @error('form.name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-section">
                <div>
                    <h2 class="font-bold">2. Clasificación y ubicación</h2>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="asset-category">Categoría</label>
                        <select id="asset-category" wire:model="form.asset_category_id">
                            <option value="">Seleccionar categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="asset-location">Ubicación</label>
                        <select id="asset-location" wire:model="form.location_id">
                            <option value="">Seleccionar ubicación</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <label for="asset-assignee">Responsable</label>
                    <select id="asset-assignee" wire:model="form.assigned_to">
                        <option value="">Seleccionar responsable</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-section">
                <div>
                    <h2 class="font-bold">3. Estado operacional</h2>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="asset-status">Estado<span class="required-mark">*</span></label>
                        <select id="asset-status" wire:model="form.status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}">{{ $statusLabels[$status] ?? Str::headline($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="asset-criticality">Criticidad<span class="required-mark">*</span></label>
                        <select id="asset-criticality" wire:model="form.criticality">
                            @foreach ($criticalities as $criticality)
                                <option value="{{ $criticality }}">{{ $criticalityLabels[$criticality] ?? Str::headline($criticality) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <label for="asset-notes">Notas operacionales</label>
                    <textarea id="asset-notes" wire:model="form.notes" rows="4"></textarea>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-border-soft pt-5 sm:flex-row">
                <button type="submit" class="btn-primary">{{ $editingId ? 'Guardar cambios' : 'Crear activo' }}</button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="btn-secondary">Cancelar edición</button>
                @endif
            </div>
        </form>
    </section>

    <section class="app-card">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold">Activos</h2>
                <p class="page-subtitle">Catálogo y ciclo de vida.</p>
            </div>
            <input wire:model.live.debounce.400ms="search" placeholder="Buscar activo..." class="sm:max-w-xs">
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="data-table min-w-[640px]">
                <thead>
                    <tr>
                        <th>Activo</th>
                        <th>Ubicación</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assets as $asset)
                        <tr>
                            <td>
                                <p class="font-semibold">{{ $asset->code }} · {{ $asset->name }}</p>
                                <p class="text-xs text-text-tertiary">{{ $asset->category?->name }} · {{ $asset->criticality }}</p>
                            </td>
                            <td>{{ $asset->location?->name ?? '-' }}</td>
                            <td>{{ $asset->assignee?->name ?? '-' }}</td>
                            <td><span class="badge-neutral">{{ $asset->status }}</span></td>
                            <td class="space-x-2 text-right">
                                <button wire:click="edit({{ $asset->id }})" class="btn-ghost">Editar</button>
                                @can('delete', $asset)
                                    <button wire:click="delete({{ $asset->id }})" wire:confirm="¿Dar de baja este activo?" class="btn-danger">Baja</button>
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
