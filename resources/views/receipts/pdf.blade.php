@php
    $bill = $payment->bill;
    $currency = $bill->billingPeriod->currency;
    $lbp = $payment->amountInLbp();
    $left = $payment->balanceAfter();
    $cleared = \Brick\Math\BigDecimal::of($left)->isZero();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $payment->number() }}</title>
    <style>
        @page { margin: 22px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1a2130; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 5px 0; vertical-align: top; }
        .muted { color: #5e6778; }
        .right { text-align: right; }
        .brand { background: #161b25; color: #FFFFFF; padding: 12px 14px; }
        .brand td { padding: 0; }
        .logo { background: #e09200; color: #1d1300; font-weight: bold; padding: 2px 7px; }
        .box { border: 1px solid #d9dde4; padding: 8px 12px; margin-top: 10px; }
        .row td { border-top: 1px solid #d9dde4; }
        .amount td { border-top: 2px solid #1a2130; font-size: 13px; font-weight: bold; padding-top: 7px; }
        .badge { padding: 2px 8px; font-weight: bold; font-size: 9px; }
        .paid { background: #e0f3e7; color: #1d8a4b; }
        .partial { background: #fdebd4; color: #b25a07; }
        .label { font-size: 8px; text-transform: uppercase; letter-spacing: 1px; color: #5e6778; }
    </style>
</head>
<body>

<div class="brand">
    <table>
        <tr>
            <td><span class="logo">&#9889;</span>&nbsp; <b style="font-size:14px;">{{ config('app.name') }}</b></td>
            <td class="right"><b>{{ $payment->number() }}</b><br>{{ $payment->paid_at->format('d M Y, H:i') }}</td>
        </tr>
    </table>
</div>

<div class="box">
    <table>
        <tr class="row"><td class="muted">Received from</td><td class="right"><b>{{ $bill->subscriber->full_name }}</b></td></tr>
        <tr class="row"><td class="muted">For bill</td><td class="right">{{ $bill->number() }} ({{ $bill->billingPeriod->period }})</td></tr>
        <tr class="row"><td class="muted">Bill total</td><td class="right">{{ $bill->total_due }} {{ $currency }}</td></tr>
        <tr class="amount"><td>Amount received</td><td class="right">{{ $payment->amount }} {{ $currency }}</td></tr>
        @if ($lbp)
            <tr><td class="muted">Approximately</td><td class="right muted">{{ $lbp }} LBP</td></tr>
        @endif
        <tr class="row"><td class="muted">Balance left</td><td class="right"><b>{{ $left }} {{ $currency }}</b></td></tr>
        <tr class="row"><td class="muted">Collected by</td><td class="right">{{ $payment->collector->name ?? '-' }}</td></tr>
        @if ($payment->note)
            <tr class="row"><td class="muted">Note</td><td class="right">{{ $payment->note }}</td></tr>
        @endif
    </table>
</div>

<table style="margin-top:10px;">
    <tr>
        <td>
            @if ($cleared)
                <span class="badge paid">BILL PAID IN FULL</span>
            @else
                <span class="badge partial">PARTIAL PAYMENT</span>
            @endif
        </td>
        <td class="right muted">Thank you</td>
    </tr>
</table>

</body>
</html>