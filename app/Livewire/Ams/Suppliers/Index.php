<?php

namespace App\Livewire\Ams\Suppliers;

use App\Events\SupplierUpdated;
use App\Models\Supplier;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[On('ams.supplier.updated')]
#[On('ams.inventory.updated')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    public ?int $editingId = null;

    /**
     * @var array<string, mixed>
     */
    public array $form = [
        'name' => '',
        'tax_id' => '',
        'contact_name' => '',
        'email' => '',
        'phone' => '',
        'is_active' => true,
    ];

    public function save(): void
    {
        $supplier = $this->editingId ? Supplier::query()->findOrFail($this->editingId) : new Supplier;
        $this->authorize($supplier->exists ? 'update' : 'create', $supplier);

        $validated = $this->validate([
            'form.name' => ['required', 'max:255'],
            'form.tax_id' => ['nullable', 'max:50', Rule::unique('suppliers', 'tax_id')->ignore($supplier->id)],
            'form.contact_name' => ['nullable', 'max:255'],
            'form.email' => ['nullable', 'email', 'max:255'],
            'form.phone' => ['nullable', 'max:50'],
            'form.is_active' => ['boolean'],
        ])['form'];

        $supplier->fill($validated)->save();
        SupplierUpdated::dispatch($supplier, $supplier->wasRecentlyCreated ? 'created' : 'updated');

        $this->resetForm();
        session()->flash('status', 'Proveedor guardado correctamente.');
    }

    public function edit(int $id): void
    {
        $supplier = Supplier::query()->findOrFail($id);
        $this->authorize('update', $supplier);
        $this->editingId = $supplier->id;
        $this->form = $supplier->only(array_keys($this->form));
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->form = ['name' => '', 'tax_id' => '', 'contact_name' => '', 'email' => '', 'phone' => '', 'is_active' => true];
    }

    public function render()
    {
        $this->authorize('viewAny', Supplier::class);

        return view('livewire.ams.suppliers.index', [
            'suppliers' => Supplier::query()->withCount('spareParts')->orderBy('name')->paginate(10),
        ])->layout('layouts.app');
    }
}
