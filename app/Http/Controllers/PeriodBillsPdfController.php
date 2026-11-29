<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillingPeriod;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PeriodBillsPdfController extends Controller
{
    /** Every bill of a month in one PDF, ordered by route and building so the collector can walk the round. */
    public function __invoke(Request $request, BillingPeriod $period)
    {
        set_time_limit(120);
        ini_set('memory_limit', '512M');

        $bills = Bill::query()
            ->join('subscribers', 'subscribers.id', '=', 'bills.subscriber_id')
            ->where('bills.billing_period_id', $period->id)
            ->when($request->integer('route'), fn ($query, $routeId) => $query->where('subscribers.route_id', $routeId))
            ->orderBy('subscribers.route_id')
            ->orderBy('subscribers.building')
            ->orderBy('subscribers.id')
            ->select('bills.*')
            ->with(['subscriber.route', 'billingPeriod', 'reading', 'payments.collector', 'adjustments'])
            ->get();

        abort_if($bills->isEmpty(), 404);

        return Pdf::loadView('bills.pdf-all', ['bills' => $bills, 'period' => $period])
            ->setPaper('a5')
            ->stream("bills-{$period->period}.pdf");
    }
}
