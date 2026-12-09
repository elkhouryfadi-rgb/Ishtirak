<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class PaymentSubmission extends Model
{
    protected $table = 'payment_submissions';
    protected $guarded = [];

    protected $casts = [
        'amount' => 'float',
        'reviewed_at' => 'datetime',
    ];

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('payment_status', 'pending');
    }

    public function getMethodLabelAttribute(): string
    {
        return Payment::METHODS[$this->method] ?? ucfirst($this->method);
    }

    // The views call it "reference"; the table calls it transaction_id
    public function getReferenceAttribute(): ?string
    {
        return $this->transaction_id;
    }
}
