<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\AuditLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    /**
     * Records a payment on a bill, safely:
     *  1. locks the bill so two people can't pay it at the same time
     *  2. inserts the payment
     *  3. updates bills.amount_paid and bills.status
     *  4. writes to audit_logs
     * All in one transaction: if any step fails, nothing is saved.
     */
    public function record(
        int $billId,
        float $amount,
        string $method,          // cash / whish / omt
        ?string $reference,      // Whish / OMT transaction id
        ?string $note,
        string $clientUuid,      // generated when the form opened; unique → blocks double submit
        int $collectorId,        // the signed-in user
        string $source = 'field',
        ?Carbon $paidAt = null,
    ): Payment {
        return DB::transaction(function () use ($billId, $amount, $method, $reference, $note, $clientUuid, $collectorId, $source, $paidAt) {

            // 1. Lock the bill row until this transaction ends
            $bill = Bill::whereKey($billId)->lockForUpdate()->firstOrFail();

            // Re-check with the locked (fresh) numbers
            $status    = $bill->getRawOriginal('status');
            $total     = (float) $bill->getRawOriginal('total_due');
            $paidSoFar = (float) $bill->getRawOriginal('amount_paid');
            $remaining = round($total - $paidSoFar, 2);

            if (! in_array($status, ['unpaid', 'partially_paid'], true)) {
                throw ValidationException::withMessages(['amount' => 'This bill is already paid.']);
            }
            if ($amount <= 0 || $amount > $remaining + 0.001) {
                throw ValidationException::withMessages(['amount' => 'The amount must be between $0.01 and the remaining ' . usd($remaining) . '.']);
            }

            // 2. Insert the payment
            $payment = Payment::create([
                'bill_id'      => $bill->id,
                'client_uuid'  => $clientUuid,
                'collector_id' => $collectorId,
                'amount'       => round($amount, 2),
                'paid_at'      => $paidAt ?? now(),
                'note'         => $note,
                'method'       => $method,
                'reference'    => $method === 'cash' ? null : $reference,
                'status'       => 'confirmed',
                'source'       => $source,
                'collected_by' => auth()->user()?->name,
                'confirmed_at' => now(),
            ]);

            // The receipt number (R-00012) is set by the Payment model when it is created.

            // 3. Update the bill
            $newPaid   = min(round($paidSoFar + $amount, 2), $total);
            $newStatus = $newPaid + 0.005 >= $total ? 'paid' : 'partially_paid';

            Bill::whereKey($bill->id)->update([
                'amount_paid' => $newPaid,
                'status'      => $newStatus,
            ]);

            // 4. Audit log
            AuditLog::create([
                'user_id' => $collectorId,
                'action' => 'payment.recorded',
                'auditable_type' => Payment::class,
                'auditable_id' => $payment->id,
                'new_values' => [
                    'bill_id' => $bill->id,
                    'amount' => round($amount, 2),
                    'method' => $method,
                    'reference' => $reference,
                    'bill_status' => $status.' → '.$newStatus,
                    'paid_before' => $paidSoFar,
                    'paid_after' => $newPaid,
                ],
            ]);

            return $payment->fresh();
        });
    }
}
