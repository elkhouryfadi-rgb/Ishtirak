<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Barryvdh\DomPDF\Facade\Pdf;

class BillPdfController extends Controller
{
    public function __invoke(Bill $bill)
    {
        $bill->load(['subscriber.route', 'billingPeriod', 'reading', 'payments.collector', 'adjustments']);

        return Pdf::loadView('bills.pdf', ['bill' => $bill])
            ->setPaper('a5')
            ->stream($bill->number().'.pdf');
    }
}
