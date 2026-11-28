<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * period: 'YYYY-MM'. status: 'open' or 'billed'.
 */
#[Fillable(['period', 'kwh_price', 'currency', 'status', 'billed_at', 'billed_by'])]
class BillingPeriod extends Model
{
    protected function casts(): array
    {
        return [
            'kwh_price' => 'decimal:4',
            'billed_at' => 'datetime',
        ];
    }

    public function billedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'billed_by');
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

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
