@php
    $metered = $bill->billing_type === 'metered';
    $currency = $bill->billingPeriod->currency;
    $lbp = $bill->remainingInLbp();
@endphp

<div class="brand">
    <table>
        <tr>
            <td><span class="logo">&#9889;</span>&nbsp; <b style="font-size:16px;">{{ config('app.name') }}</b></td>
            <td class="right"><b>{{ $bill->number() }}</b><br>{{ $bill->billingPeriod->period }}</td>
        </tr>
    </table>
</div>

<div class="box">
    <table>
        <tr>
            <td>
                <span class="label">Subscriber</span><br>
                <b style="font-size:13px;">{{ $bill->subscriber->full_name }}</b><br>
                {{ $bill->subscriber->building }}{{ $bill->subscriber->unit ? ', ' . $bill->subscriber->unit : '' }}<br>
                <span class="muted">{{ $bill->subscriber->route->name ?? '' }}</span>
            </td>
            <td class="right">
                <span class="label">Plan</span><br>
                {{ $metered ? 'Metered' : 'Fixed' }} &middot; {{ $bill->amperage }}A<br>
                @if ($metered && $bill->subscriber->meter_number)
                    <span class="muted">Meter {{ $bill->subscriber->meter_number }}</span>
                @endif
            </td>
        </tr>
    </table>
</div>

<div class="box">
    <table>
        @if ($metered)
            <tr class="row"><td>Previous reading</td><td class="right">{{ $bill->reading?->previous_value ?? '-' }}</td></tr>
            <tr class="row"><td>Current reading</td><td class="right">{{ $bill->reading?->current_value ?? '-' }}</td></tr>
            <tr class="row"><td>Consumption</td><td class="right">{{ $bill->consumption_kwh }} kWh</td></tr>
            <tr class="row"><td>{{ $bill->consumption_kwh }} kWh &times; {{ $bill->kwh_price }}</td><td class="right">{{ $bill->energy_charge }}</td></tr>
            <tr class="row"><td>Monthly fee ({{ $bill->amperage }}A)</td><td class="right">{{ $bill->fixed_charge }}</td></tr>
        @else
            <tr class="row"><td>Fixed plan {{ $bill->amperage }}A (monthly flat amount)</td><td class="right">{{ $bill->fixed_charge }}</td></tr>
        @endif

        @if (\Brick\Math\BigDecimal::of($bill->carried_balance)->isPositive())
            <tr class="row"><td>Unpaid from earlier months</td><td class="right">{{ $bill->carried_balance }}</td></tr>
        @endif

        @foreach ($bill->adjustments as $adjustment)
            <tr class="row"><td>Adjustment: {{ $adjustment->reason }}</td><td class="right">{{ $adjustment->amount }}</td></tr>
        @endforeach

        <tr class="row"><td><b>Total due</b></td><td class="right"><b>{{ $bill->total_due }} {{ $currency }}</b></td></tr>

        @foreach ($bill->payments as $payment)
            <tr class="row">
                <td class="muted">Payment {{ $payment->paid_at->format('d M Y') }}@if ($payment->collector), {{ $payment->collector->name }}@endif</td>
                <td class="right">-{{ $payment->amount }}</td>
            </tr>
        @endforeach

        <tr class="total">
            <td>{{ \Brick\Math\BigDecimal::of($bill->amount_paid)->isPositive() ? 'Left to pay' : 'Amount to pay' }}</td>
            <td class="right">{{ $bill->remaining() }} {{ $currency }}</td>
        </tr>

        @if ($lbp)
            <tr><td class="muted">Approximately</td><td class="right muted">{{ $lbp }} LBP</td></tr>
        @endif
    </table>
</div>

<table style="margin-top:12px;">
    <tr>
        <td>
            @if ($bill->status === 'paid')
                <span class="badge paid">PAID</span>
            @elseif ($bill->status === 'partially_paid')
                <span class="badge partial">PARTIALLY PAID</span>
            @elseif ($bill->status === 'carried_over')
                <span class="badge unpaid">CARRIED TO NEXT BILL</span>
            @else
                <span class="badge unpaid">UNPAID</span>
            @endif
        </td>
        <td class="right muted">Issued {{ $bill->created_at->format('d M Y') }}</td>
    </tr>
</table>