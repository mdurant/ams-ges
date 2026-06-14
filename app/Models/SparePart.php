<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['supplier_id', 'sku', 'name', 'unit_cost', 'stock_current', 'stock_min', 'is_active'])]
class SparePart extends Model
{
    use SoftDeletes;

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function isBelowMinimum(): bool
    {
        return $this->stock_current <= $this->stock_min;
    }

    protected function casts(): array
    {
        return [
            'unit_cost' => 'decimal:2',
            'stock_current' => 'integer',
            'stock_min' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
