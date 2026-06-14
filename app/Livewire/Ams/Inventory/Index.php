<?php

namespace App\Livewire\Ams\Inventory;

use App\Events\InventoryUpdated;
use App\Models\InventoryMovement;
use App\Models\SparePart;
use App\Models\Supplier;
use App\Models\WorkOrder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[On('ams.inventory.updated')]
#[On('ams.supplier.updated')]
#[On('ams.work-order.updated')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    /**
     * @var array<string, mixed>
     */
    public array $partForm = [
        'supplier_id' => null,
        'sku' => '',
        'name' => '',
        'unit_cost' => 0,
        'stock_current' => 0,
        'stock_min' => 0,
    ];

    /**
     * @var array<string, mixed>
     */
    public array $movementForm = [
        'spare_part_id' => null,
        'work_order_id' => null,
        'type' => 'in',
        'quantity' => 1,
        'unit_cost' => null,
        'notes' => '',
    ];

    public function savePart(): void
    {
        $this->authorize('create', SparePart::class);

        $validated = $this->validate([
            'partForm.supplier_id' => ['nullable', 'exists:suppliers,id'],
            'partForm.sku' => ['required', 'max:100', 'unique:spare_parts,sku'],
            'partForm.name' => ['required', 'max:255'],
            'partForm.unit_cost' => ['required', 'numeric', 'min:0'],
            'partForm.stock_current' => ['required', 'integer', 'min:0'],
            'partForm.stock_min' => ['required', 'integer', 'min:0'],
        ])['partForm'];

        $part = SparePart::query()->create($validated);
        InventoryUpdated::dispatch($part, null, 'part-created');

        $this->partForm = ['supplier_id' => null, 'sku' => '', 'name' => '', 'unit_cost' => 0, 'stock_current' => 0, 'stock_min' => 0];
        session()->flash('status', 'Repuesto creado correctamente.');
    }

    public function saveMovement(): void
    {
        $this->authorize('create', SparePart::class);

        $validated = $this->validate([
            'movementForm.spare_part_id' => ['required', 'exists:spare_parts,id'],
            'movementForm.work_order_id' => ['nullable', 'exists:work_orders,id'],
            'movementForm.type' => ['required', Rule::in(InventoryMovement::TYPES)],
            'movementForm.quantity' => ['required', 'integer', 'min:1'],
            'movementForm.unit_cost' => ['nullable', 'numeric', 'min:0'],
            'movementForm.notes' => ['nullable', 'string'],
        ])['movementForm'];

        $result = DB::transaction(function () use ($validated): ?array {
            $part = SparePart::query()->lockForUpdate()->findOrFail($validated['spare_part_id']);
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'out' && $part->stock_current < $quantity) {
                $this->addError('movementForm.quantity', 'No hay stock suficiente para la salida.');

                return null;
            }

            $part->stock_current = match ($validated['type']) {
                'in' => $part->stock_current + $quantity,
                'out' => $part->stock_current - $quantity,
                'adjustment' => $quantity,
            };
            $part->save();

            $movement = InventoryMovement::query()->create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            return [$part, $movement];
        });

        if ($this->getErrorBag()->isNotEmpty() || ! $result) {
            return;
        }

        [$part, $movement] = $result;
        InventoryUpdated::dispatch($part, $movement, 'movement-created');

        $this->movementForm = ['spare_part_id' => null, 'work_order_id' => null, 'type' => 'in', 'quantity' => 1, 'unit_cost' => null, 'notes' => ''];
        session()->flash('status', 'Movimiento de inventario registrado.');
    }

    public function render()
    {
        $this->authorize('viewAny', SparePart::class);

        return view('livewire.ams.inventory.index', [
            'parts' => SparePart::query()->with('supplier')->orderBy('name')->paginate(10),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'workOrders' => WorkOrder::query()->orderByDesc('id')->limit(100)->get(),
            'movements' => InventoryMovement::query()->with(['sparePart', 'workOrder', 'user'])->latest()->limit(12)->get(),
            'movementTypes' => InventoryMovement::TYPES,
        ])->layout('layouts.app');
    }
}
