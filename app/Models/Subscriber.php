<?php

namespace App\Models;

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
class Subscriber extends Model
{
    use HasFactory, SoftDeletes;

    public const METERED = 'metered';

    public const FIXED = 'fixed';

    protected $fillable = [
        'route_id', 'full_name', 'building', 'unit', 'phone',
        'billing_type', 'amperage', 'meter_number', 'initial_reading',
    ];

    protected function casts(): array
    {
        return ['initial_reading' => 'decimal:1', 'amperage' => 'integer'];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(ReadingRoute::class, 'route_id');
    }

    /** Same as route(); the payments pages use this name. */
    public function readingRoute(): BelongsTo
    {
        return $this->route();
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
        return $this->billing_type === self::METERED;
    }

    public function scopeMetered(Builder $query): void
    {
        $query->where('billing_type', self::METERED);
    }

    public function scopeFixed(Builder $query): void
    {
        $query->where('billing_type', self::FIXED);
    }

    /** Short code shown in lists, e.g. S007. */
    public function getCodeAttribute(): string
    {
        return 'S'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    // ---- Used by the payments and dashboard pages ----

    public function getNameAttribute(): string
    {
        return (string) $this->full_name;
    }

    /** Route name without the word "Route", e.g. "A - Abou Samra". */
    public function getRouteLabelAttribute(): string
    {
        return trim(str_ireplace('Route', '', $this->route?->name ?? '—'));
    }

    public function getPlanAttribute(): string
    {
        return $this->billing_type === self::FIXED ? 'amp' : 'metered';
    }

    public function getAmpsAttribute(): int
    {
        return (int) $this->amperage;
    }

    public function latestUnpaidBill(): ?Bill
    {
        return $this->bills()
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->orderByDesc('billing_period_id')
            ->orderByDesc('id')
            ->first();
    }
}
