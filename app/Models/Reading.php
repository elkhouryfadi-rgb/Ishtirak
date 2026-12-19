<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * One reading per subscriber per billing period.
 * client_uuid is generated on the phone to prevent duplicate uploads.
 */
#[Fillable([
    'client_uuid', 'subscriber_id', 'billing_period_id', 'reader_id',
    'previous_value', 'current_value', 'consumption_kwh',
    'is_flagged', 'note', 'recorded_at',
])]
class Reading extends Model
{
    protected function casts(): array
    {
        return [
            'previous_value' => 'decimal:1',
            'current_value' => 'decimal:1',
            'consumption_kwh' => 'decimal:1',
            'is_flagged' => 'boolean',
            'recorded_at' => 'datetime',
        ];
    }

    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class)->withTrashed();
    }

    public function billingPeriod(): BelongsTo
    {
        return $this->belongsTo(BillingPeriod::class);
    }

    public function reader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reader_id');
    }

    public function bill(): HasOne
    {
        return $this->hasOne(Bill::class);
    }
}
