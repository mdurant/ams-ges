<?php

namespace App\Livewire\Ams\Assets;

use App\Events\AssetUpdated;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[On('ams.asset.updated')]
#[On('ams.user.updated')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public ?int $editingId = null;

    /**
     * @var array<string, mixed>
     */
    public array $form = [
        'code' => '',
        'name' => '',
        'serial_number' => '',
        'asset_category_id' => null,
        'location_id' => null,
        'assigned_to' => null,
        'status' => 'active',
        'criticality' => 'medium',
        'purchase_date' => null,
        'warranty_until' => null,
        'notes' => '',
    ];

    public function save(): void
    {
        $asset = $this->editingId ? Asset::query()->findOrFail($this->editingId) : new Asset;
        $this->authorize($asset->exists ? 'update' : 'create', $asset);

        $validated = $this->validate([
            'form.code' => ['required', 'max:50', Rule::unique('assets', 'code')->ignore($asset->id)],
            'form.name' => ['required', 'max:255'],
            'form.serial_number' => ['nullable', 'max:255'],
            'form.asset_category_id' => ['nullable', 'exists:asset_categories,id'],
            'form.location_id' => ['nullable', 'exists:locations,id'],
            'form.assigned_to' => ['nullable', 'exists:users,id'],
            'form.status' => ['required', Rule::in(Asset::STATUSES)],
            'form.criticality' => ['required', Rule::in(Asset::CRITICALITIES)],
            'form.purchase_date' => ['nullable', 'date'],
            'form.warranty_until' => ['nullable', 'date'],
            'form.notes' => ['nullable', 'string'],
        ])['form'];

        $asset->fill($validated)->save();
        AssetUpdated::dispatch($asset, $asset->wasRecentlyCreated ? 'created' : 'updated');

        $this->resetForm();
        session()->flash('status', 'Activo guardado correctamente.');
    }

    public function edit(int $id): void
    {
        $asset = Asset::query()->findOrFail($id);
        $this->authorize('update', $asset);

        $this->editingId = $asset->id;
        $this->form = $asset->only(array_keys($this->form));
    }

    public function delete(int $id): void
    {
        $asset = Asset::query()->findOrFail($id);
        $this->authorize('delete', $asset);
        $asset->delete();
        AssetUpdated::dispatch($asset, 'deleted');

        session()->flash('status', 'Activo dado de baja.');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->form = [
            'code' => '',
            'name' => '',
            'serial_number' => '',
            'asset_category_id' => null,
            'location_id' => null,
            'assigned_to' => null,
            'status' => 'active',
            'criticality' => 'medium',
            'purchase_date' => null,
            'warranty_until' => null,
            'notes' => '',
        ];
    }

    public function render()
    {
        $this->authorize('viewAny', Asset::class);

        return view('livewire.ams.assets.index', [
            'assets' => Asset::query()
                ->with(['category', 'location', 'assignee'])
                ->when($this->search !== '', fn ($query) => $query->search($this->search))
                ->latest()
                ->paginate(10),
            'categories' => AssetCategory::query()->orderBy('name')->get(),
            'locations' => Location::query()->orderBy('name')->get(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'statuses' => Asset::STATUSES,
            'criticalities' => Asset::CRITICALITIES,
        ])->layout('layouts.app');
    }
}
