<?php

namespace App\Models;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /** Ways a subscriber can pay. */
    public const METHODS = [
        'cash' => 'Cash',
        'whish' => 'Whish',
        'omt' => 'OMT',
    ];

    protected $fillable = [
        'client_uuid', 'bill_id', 'collector_id', 'amount', 'paid_at', 'note',
        'receipt_no', 'method', 'reference', 'status', 'source', 'payer_phone', 'collected_by', 'confirmed_at',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'datetime', 'confirmed_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // One receipt number for both the payments pages and the PDF receipt.
        static::created(function (Payment $payment) {
            if ($payment->receipt_no === null) {
                $payment->receipt_no = $payment->number();
                $payment->saveQuietly();
            }
        });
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

    public function scopeConfirmed(Builder $q): Builder
    {
        return $q->where('status', 'confirmed');
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('status', 'pending');
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->method] ?? ucfirst((string) $this->method);
    }

    public function getStatusLabelAttribute(): string
    {
        return ['confirmed' => 'Confirmed', 'pending' => 'To check', 'rejected' => 'Rejected'][$this->status] ?? (string) $this->status;
    }

    public function getStatusChipAttribute(): string
    {
        return ['confirmed' => 'ok', 'pending' => 'info', 'rejected' => 'bad'][$this->status] ?? 'neu';
    }

    /** WhatsApp message to the subscriber with the receipt. */
    public function getWhatsappReceiptUrlAttribute(): string
    {
        $bill = $this->bill;
        $text = "Hello {$bill->subscriber->name}, we received ".usd($this->amount)
            ." for your {$bill->month} generator bill (receipt {$this->receipt_no}). "
            .($bill->left > 0.005 ? 'Left to pay: '.usd($bill->left).'.' : 'Your bill is fully paid. Thank you!');

        return wa_link($bill->subscriber->phone, $text);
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
