<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\PaymentSubmission;
use App\Models\BillingPeriod;

class DashboardController extends Controller
{
    public function index()
    {
        $bills     = Bill::with(['subscriber.route', 'payments'])->get();
         // The open billing month, or the latest one if none is open
        $period = BillingPeriod::open()->first()
            ?? BillingPeriod::orderByDesc('period')->first();
        $confirmed = Payment::confirmed()->get();
        $pending   = PaymentSubmission::pending()->get();

        $billed      = $bills->sum('total');
        $collected   = $bills->sum(fn ($b) => min($b->paid, $b->total));
        $outstanding = $billed - $collected;
        $openBills   = $bills->filter(fn ($b) => $b->left > 0.005)->count();

        $kpis = [
            ['label' => 'Billed',      'value' => usd($billed),      'note' => $bills->count() . ' bills · incl. arrears'],
            ['label' => 'Collected',   'value' => usd($collected),   'note' => ($billed > 0 ? round($collected / $billed * 100) : 0) . '% of billed'],
            ['label' => 'Outstanding', 'value' => usd($outstanding), 'note' => $openBills . ' open · ' . lbp($outstanding)],
            ['label' => 'To confirm',  'value' => $pending->count(), 'note' => $pending->count() ? usd($pending->sum('amount')) . ' in Whish / OMT' : 'nothing waiting'],
                        'periodLabel'  => $period?->label,
            ];

       
        $byMethod = collect(Payment::METHODS)->map(function ($label, $key) use ($confirmed, $collected) {
            $sum = $confirmed->where('method', $key)->sum('amount');
            return [
                'key'     => $key,
                'label'   => $label,
                'amount'  => $sum,
                'count'   => $confirmed->where('method', $key)->count(),
                'percent' => $collected > 0 ? round($sum / $collected * 100) : 0,
            ];
        })->values();

    
        $byRoute = $bills->groupBy(fn ($b) => $b->subscriber->route_label)->map(function ($group, $route) {
            $due = $group->sum('total');
            $got = $group->sum(fn ($b) => min($b->paid, $b->total));
            return ['route' => $route, 'text' => usd($got) . ' / ' . usd($due), 'percent' => $due > 0 ? round($got / $due * 100) : 0];
        })->sortKeys()->values();

        $recent = Payment::with('bill.subscriber', 'bill.billingPeriod')->where('status', 'confirmed')->latest()->take(8)->get();

        return view('dashboard', [
            'kpis'         => $kpis,
            'byMethod'     => $byMethod,
            'byRoute'      => $byRoute,
            'recent'       => $recent,
            'pendingCount' => $pending->count(),
        ]);
    }
}
