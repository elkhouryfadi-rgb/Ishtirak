<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptPdfController extends Controller
{
    public function __invoke(Payment $payment)
    {
        $payment->load(['bill.subscriber', 'bill.billingPeriod', 'collector']);

        return Pdf::loadView('receipts.pdf', ['payment' => $payment])
            ->setPaper('a6')
            ->stream($payment->number().'.pdf');
    }
}
