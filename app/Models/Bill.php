<?php

namespace App\Models;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Bill extends Model
{
    protected $fillable = [
        'subscriber_id', 'billing_period_id', 'reading_id', 'billing_type', 'amperage',
        'consumption_kwh', 'kwh_price', 'energy_charge', 'fixed_charge', 'carried_balance', 'adjustment_total',
        'total_due', 'amount_paid', 'status', 'carried_into_bill_id', 'public_code',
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

    /** Whish / OMT transfers the subscriber reported from their pay page. */
    public function submissions(): HasMany
    {
        return $this->hasMany(PaymentSubmission::class);
    }

    protected static function booted(): void
    {
        // Every bill gets a random code for the subscriber's pay link (/pay/{code}).
        static::creating(function (Bill $bill) {
            $bill->public_code ??= Str::lower(Str::random(10));
        });
    }

    // ------------------------------------------------------------------
    // Payments & dashboard pages. These read the billing columns above,
    // so there is one source of truth for every amount.
    // ------------------------------------------------------------------

    public function getNumberAttribute(): string
    {
        return $this->number();
    }

    public function getTotalAttribute(): float
    {
        return round((float) $this->getRawOriginal('total_due'), 2);
    }

    /** Sum of confirmed payments. */
    public function getPaidAttribute(): float
    {
        return round((float) $this->payments->where('status', 'confirmed')->sum('amount'), 2);
    }

    /** Transfers the subscriber reported that nobody has checked yet. */
    public function getPendingAmountAttribute(): float
    {
        return round((float) $this->submissions->where('payment_status', 'pending')->sum('amount'), 2);
    }

    /** What is still owed. A carried-over bill owes nothing: its remainder moved to the next bill. */
    public function getLeftAttribute(): float
    {
        if ($this->getRawOriginal('status') === 'carried_over') {
            return 0.0;
        }

        return max(0, round($this->total - $this->paid, 2));
    }

    public function getRemainingAttribute(): float
    {
        return $this->left;
    }

    /** Chip colour on the payments pages: ok / info / warn / neu. */
    public function getPayStatusAttribute(): string
    {
        if ($this->getRawOriginal('status') === 'carried_over') {
            return 'neu';
        }
        if ($this->left < 0.005) {
            return 'ok';
        }
        if ($this->pending_amount > 0) {
            return 'info';
        }

        return $this->paid > 0 ? 'warn' : 'neu';
    }

    public function getPayStatusLabelAttribute(): string
    {
        if ($this->getRawOriginal('status') === 'carried_over') {
            return 'Carried over';
        }

        return [
            'ok' => 'Paid',
            'info' => 'Transfer to check',
            'warn' => 'Partial',
            'neu' => 'Open',
        ][$this->pay_status];
    }

    public function getMonthAttribute(): string
    {
        return $this->billingPeriod?->label ?? '';
    }

    public function getPeriodLabelAttribute(): string
    {
        return $this->month;
    }

    public function getKwhAttribute(): ?float
    {
        return $this->consumption_kwh === null ? null : (float) $this->consumption_kwh;
    }

    public function getRateAttribute(): float
    {
        return (float) $this->kwh_price;
    }

    /** Monthly fee on a metered bill. */
    public function getFeeAttribute(): float
    {
        return $this->billing_type === 'metered' ? (float) $this->fixed_charge : 0.0;
    }

    /** Flat amount on a fixed-amperage bill. */
    public function getAmpRateAttribute(): float
    {
        return $this->billing_type === 'fixed' ? (float) $this->fixed_charge : 0.0;
    }

    /** This month's charges, before the carried balance. */
    public function getBaseAttribute(): float
    {
        return round((float) $this->energy_charge + (float) $this->fixed_charge + (float) $this->adjustment_total, 2);
    }

    public function getArrearsAttribute(): float
    {
        return (float) $this->carried_balance;
    }

    public function getPrevReadingAttribute(): ?float
    {
        return $this->reading ? (float) $this->reading->previous_value : null;
    }

    public function getCurrReadingAttribute(): ?float
    {
        return $this->reading ? (float) $this->reading->current_value : null;
    }

    /** Due 15 days after the bills were generated. */
    public function getDueDateAttribute(): Carbon
    {
        $from = $this->billingPeriod?->billed_at ?? $this->created_at ?? now();

        return Carbon::parse($from)->addDays(15);
    }

    public function getPublicUrlAttribute(): string
    {
        if (! $this->public_code) {
            $this->public_code = Str::lower(Str::random(10));
            $this->saveQuietly();
        }

        return route('pay.show', $this->public_code);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $text = "Hello {$this->subscriber->name}, your {$this->month} generator bill from "
            .config('ishtirak.operator').' is '.usd($this->left).".\n"
            ."View your bill and pay here: {$this->public_url}";

        return wa_link($this->subscriber->phone, $text);
    }

    /** Recompute amount_paid and status from the confirmed payments. */
    public function syncPaid(): void
    {
        if ($this->getRawOriginal('status') === 'carried_over') {
            return; // the remainder already moved to the next bill
        }

        $paid = (float) $this->payments()->where('status', 'confirmed')->sum('amount');
        $total = $this->total;
        $paid = min($paid, $total);
        $state = $paid <= 0 ? 'unpaid' : ($paid + 0.005 >= $total ? 'paid' : 'partially_paid');

        static::whereKey($this->id)->update([
            'amount_paid' => $paid,
            'status' => $state,
        ]);
    }
}
