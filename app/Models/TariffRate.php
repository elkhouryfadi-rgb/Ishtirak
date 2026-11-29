<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TariffRate extends Model
{
    protected $fillable = ['billing_period_id', 'amperage', 'metered_fixed_fee', 'fixed_flat_amount'];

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
