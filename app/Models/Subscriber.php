<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * billing_type: 'metered' (needs meter_number + initial_reading) or 'fixed' (both must be null).
 * phone must never be sent to readers (BR-07).
 */
#[Fillable([
    'route_id', 'full_name', 'building', 'unit', 'phone',
    'billing_type', 'amperage', 'meter_number', 'initial_reading',
])]
class Subscriber extends Model
{
    use HasFactory, SoftDeletes;

    public const METERED = 'metered';
    public const FIXED = 'fixed';

    protected function casts(): array
    {
        return [
            'amperage' => 'integer',
            'initial_reading' => 'decimal:1',
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(ReadingRoute::class, 'route_id');
    }

    public function readings(): HasMany
    {
        return $this->hasMany(Reading::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function isMetered(): bool
    {
        return $this->billing_type === 'metered';
    }

    /** Short display code, e.g. S012. */
    public function getCodeAttribute(): string
    {
        return 'S' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    public function scopeMetered(Builder $query): void
    {
        $query->where('billing_type', 'metered');
    }

    public function scopeFixed(Builder $query): void
    {
        $query->where('billing_type', 'fixed');
    }
}