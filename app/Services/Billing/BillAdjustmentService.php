<?php

namespace App\Services\Billing;

use App\Exceptions\BillingException;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\BillAdjustment;
use App\Models\User;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\DB;

class BillAdjustmentService
{
    /**
     * Add a visible adjustment line to an issued bill (negative amount = credit).
     *
     * @throws BillingException INVALID_AMOUNT | REASON_REQUIRED | BILL_CLOSED | TOTAL_BELOW_PAID
     */
    public function adjust(Bill $bill, string $amount, string $reason, User $actor): BillAdjustment
    {
        $amount = trim($amount);
        $reason = trim($reason);

        if (! preg_match('/^-?\d{1,10}(\.\d{1,2})?$/', $amount) || BigDecimal::of($amount)->isZero()) {
            throw new BillingException('INVALID_AMOUNT', 'Enter a non-zero amount with up to 2 decimals. Use a minus sign for a credit.');
        }

        if ($reason === '' || mb_strlen($reason) > 255) {
            throw new BillingException('REASON_REQUIRED', 'A reason is required (up to 255 characters).');
        }

        return DB::transaction(function () use ($bill, $amount, $reason, $actor) {
            $bill = Bill::whereKey($bill->id)->lockForUpdate()->firstOrFail();

            if (! in_array($bill->status, ['unpaid', 'partially_paid'], true)) {
                throw new BillingException('BILL_CLOSED', 'This bill is paid or already carried over and cannot be adjusted.');
            }

            $newTotal = BigDecimal::of($bill->total_due)->plus($amount);

            if ($newTotal->isLessThan($bill->amount_paid)) {
                throw new BillingException('TOTAL_BELOW_PAID', "The adjustment would bring the total below the {$bill->amount_paid} already paid.");
            }

            $status = $newTotal->isEqualTo($bill->amount_paid)
                ? 'paid'
                : (BigDecimal::of($bill->amount_paid)->isPositive() ? 'partially_paid' : 'unpaid');

            $old = ['total_due' => $bill->total_due, 'adjustment_total' => $bill->adjustment_total, 'status' => $bill->status];

            $adjustment = $bill->adjustments()->create([
                'user_id' => $actor->id,
                'amount' => $amount,
                'reason' => $reason,
            ]);

            $bill->update([
                'adjustment_total' => (string) BigDecimal::of($bill->adjustment_total)->plus($amount)->toScale(2, RoundingMode::HalfUp),
                'total_due' => (string) $newTotal->toScale(2, RoundingMode::HalfUp),
                'status' => $status,
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'bill.adjusted',
                'auditable_type' => Bill::class,
                'auditable_id' => $bill->id,
                'old_values' => $old,
                'new_values' => [
                    'total_due' => $bill->total_due,
                    'adjustment_total' => $bill->adjustment_total,
                    'status' => $bill->status,
                    'adjustment' => $amount,
                ],
                'reason' => $reason,
            ]);

            return $adjustment;
        });
    }
}
