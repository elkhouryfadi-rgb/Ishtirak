<?php

namespace App\Models;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['client_uuid', 'bill_id', 'collector_id', 'amount', 'paid_at', 'note'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    /** Printable receipt number, e.g. R-00012. */
    public function number(): string
    {
        return sprintf('R-%05d', $this->id);
    }

    /** What the bill still owed right after this payment, as an exact "0.00" string. */
    public function balanceAfter(): string
    {
        $paidUpToHere = static::where('bill_id', $this->bill_id)
            ->where('id', '<=', $this->id)
            ->pluck('amount')
            ->reduce(fn (BigDecimal $sum, $amount) => $sum->plus((string) $amount), BigDecimal::zero());

        return (string) BigDecimal::of($this->bill->total_due)
            ->minus($paidUpToHere)
            ->toScale(2, RoundingMode::HalfUp);
    }

    /** This payment in LBP (display only), rounded to the nearest 1,000. Null when the period has no rate. */
    public function amountInLbp(): ?string
    {
        $rate = $this->bill->billingPeriod->lbp_rate;
        if ($rate === null) {
            return null;
        }

        $lbp = BigDecimal::of($this->amount)
            ->multipliedBy($rate)
            ->dividedBy('1000', 0, RoundingMode::HalfUp)
            ->multipliedBy('1000');

        return number_format((int) (string) $lbp);
    }
}
