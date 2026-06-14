<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'tax_id', 'contact_name', 'email', 'phone', 'is_active'])]
class Supplier extends Model
{
    use SoftDeletes;

    public function spareParts(): HasMany
    {
        return $this->hasMany(SparePart::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
