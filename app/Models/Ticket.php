<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'asset_id',
    'requester_id',
    'assignee_id',
    'folio',
    'title',
    'description',
    'priority',
    'status',
    'sla_due_at',
    'resolved_at',
])]
class Ticket extends Model
{
    use LogsActivity, SoftDeletes;

    public const PRIORITIES = ['low', 'medium', 'high', 'critical'];

    public const STATUSES = ['open', 'triage', 'in_progress', 'resolved', 'closed', 'cancelled'];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(AmsComment::class, 'commentable');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->can('tickets.view')) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($user): void {
            $query->where('requester_id', $user->id)
                ->orWhere('assignee_id', $user->id);
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('ams.tickets')
            ->logFillable()
            ->logOnlyDirty();
    }

    protected function casts(): array
    {
        return [
            'sla_due_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }
}
