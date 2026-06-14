<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['asset_id', 'name', 'frequency_days', 'next_due_at', 'is_active'])]
class MaintenancePlan extends Model
{
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    protected function casts(): array
    {
        return [
            'frequency_days' => 'integer',
            'next_due_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
