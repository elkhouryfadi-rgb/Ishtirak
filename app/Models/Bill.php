<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * The database enforces: total_due = energy_charge + fixed_charge + carried_balance,
 * and 0 <= amount_paid <= total_due.
 * status: unpaid, partially_paid, paid, carried_over.
 */
#[Fillable([
    'subscriber_id', 'billing_period_id', 'reading_id',
    'billing_type', 'amperage', 'consumption_kwh', 'kwh_price',
    'energy_charge', 'fixed_charge', 'carried_balance', 'total_due',
    'amount_paid', 'status', 'carried_into_bill_id',
])]
class Bill extends Model
{
    protected function casts(): array
    {
        return [
            'amperage' => 'integer',
            'consumption_kwh' => 'decimal:1',
            'kwh_price' => 'decimal:4',
            'energy_charge' => 'decimal:2',
            'fixed_charge' => 'decimal:2',
            'carried_balance' => 'decimal:2',
            'total_due' => 'decimal:2',
            'amount_paid' => 'decimal:2',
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

    /** Null for fixed-amperage bills. */
    public function reading(): BelongsTo
    {
        return $this->belongsTo(Reading::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** The next bill that took over this bill's unpaid remainder. */
    public function carriedInto(): BelongsTo
    {
        return $this->belongsTo(Bill::class, 'carried_into_bill_id');
    }

    /** The previous bill whose remainder was carried into this one. */
    public function carriedFrom(): HasOne
    {
        return $this->hasOne(Bill::class, 'carried_into_bill_id');
    }

    public function remaining(): string
    {
        return bcsub((string) $this->total_due, (string) $this->amount_paid, 2);
    }
}
