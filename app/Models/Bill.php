<?php

namespace App\Models;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bill extends Model
{
    protected $fillable = [
        'subscriber_id', 'billing_period_id', 'reading_id', 'billing_type', 'amperage',
        'consumption_kwh', 'kwh_price', 'energy_charge', 'fixed_charge', 'carried_balance', 'adjustment_total',
        'total_due', 'amount_paid', 'status', 'carried_into_bill_id',
    ];

    protected function casts(): array
    {
        return [
            'amperage' => 'integer',
            'consumption_kwh' => 'decimal:1',
            'kwh_price' => 'decimal:4',
            'energy_charge' => 'decimal:2',
            'fixed_charge' => 'decimal:2',
            'carried_balance' => 'decimal:2',
            'adjustment_total' => 'decimal:2',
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

    public function reading(): BelongsTo
    {
        return $this->belongsTo(Reading::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(BillAdjustment::class)->orderBy('id');
    }

    /** Amount still owed, as an exact "0.00" string. */
    public function remaining(): string
    {
        return (string) BigDecimal::of($this->total_due)
            ->minus($this->amount_paid)
            ->toScale(2, RoundingMode::HalfUp);
    }

    /** Remaining balance in LBP (display only), rounded to the nearest 1,000. Null when no rate is set. */
    public function remainingInLbp(): ?string
    {
        $rate = $this->billingPeriod->lbp_rate;
        if ($rate === null) {
            return null;
        }

        $lbp = BigDecimal::of($this->remaining())
            ->multipliedBy($rate)
            ->dividedBy('1000', 0, RoundingMode::HalfUp)
            ->multipliedBy('1000');

        return number_format((int) (string) $lbp);
    }

    /** Printable bill number, e.g. B-2612-0042. */
    public function number(): string
    {
        return sprintf('B-%s-%04d', str_replace('-', '', substr($this->billingPeriod->period, 2)), $this->id);
    }
}
