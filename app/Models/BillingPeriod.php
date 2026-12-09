<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class BillingPeriod extends Model
{
    protected $fillable = ['period', 'kwh_price', 'currency', 'lbp_rate', 'status', 'billed_at', 'billed_by'];

    protected function casts(): array
    {
        return [
            'kwh_price' => 'decimal:4',
            'lbp_rate' => 'decimal:2',
            'billed_at' => 'datetime',
        ];
    }

    public function tariffRates(): HasMany
    {
        return $this->hasMany(TariffRate::class);
    }

    public function readings(): HasMany
    {
        return $this->hasMany(Reading::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /** The rate row for one amperage (e.g. 5 or 10), or null if none is set. */
    public function rateFor(int $amperage): ?TariffRate
    {
        return $this->tariffRates->firstWhere('amperage', $amperage);
    }

    /** The user who generated the bills. */
    public function billedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'billed_by');
    }

    /** e.g. "December 2026". */
    public function getLabelAttribute(): string
    {
        return Carbon::createFromFormat('Y-m', $this->period)->format('F Y');
    }

    /** e.g. "December". */
    public function getMonthNameAttribute(): string
    {
        return Carbon::createFromFormat('Y-m', $this->period)->format('F');
    }
}
