<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

#[Fillable(['user_id', 'purpose', 'code_hash', 'attempts', 'last_sent_at', 'expires_at', 'consumed_at'])]
class OneTimeCode extends Model
{
    public const PURPOSE_EMAIL_VERIFICATION = 'email_verification';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function matches(string $code): bool
    {
        return ! $this->isExpired()
            && $this->consumed_at === null
            && Hash::check($code, $this->code_hash);
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function consume(): void
    {
        $this->forceFill(['consumed_at' => now()])->save();
    }

    protected function casts(): array
    {
        return [
            'attempts' => 'integer',
            'last_sent_at' => 'datetime',
            'expires_at' => 'datetime',
            'consumed_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function usable(Builder $query): void
    {
        $query->whereNull('consumed_at')->where('expires_at', '>', now());
    }
}
