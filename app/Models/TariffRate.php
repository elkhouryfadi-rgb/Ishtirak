<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One row per (billing period, amperage).
 * metered_fixed_fee: monthly fee added to metered bills.
 * fixed_flat_amount: the whole bill for fixed-amperage subscribers.
 */
#[Fillable(['billing_period_id', 'amperage', 'metered_fixed_fee', 'fixed_flat_amount'])]
class TariffRate extends Model
{
    protected function casts(): array
    {
        return [
            'amperage' => 'integer',
            'metered_fixed_fee' => 'decimal:2',
            'fixed_flat_amount' => 'decimal:2',
        ];
    }

    public function billingPeriod(): BelongsTo
    {
        return $this->belongsTo(BillingPeriod::class);
    }
}
