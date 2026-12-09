@extends('layouts.payments')
@section('title', 'Receipt ' . $payment->receipt_no)

@section('content')
@php $bill = $payment->bill; @endphp
<div class="page-narrow">
  <a class="back" href="{{ route('payments.index') }}">← Payments</a>

  <div class="card">
    <div class="card-h">
      <h2>Receipt {{ $payment->receipt_no }}</h2>
      <span class="chip {{ $payment->status_chip }}">{{ $payment->status_label }}</span>
    </div>

    <div class="paper">
      <div class="hd">
        <span><b>{{ config('ishtirak.operator') }}</b><br>{{ config('ishtirak.town') }}</span>
        <span style="text-align:right">{{ $payment->receipt_no }}<br>{{ ($payment->paid_at ? \Illuminate\Support\Carbon::parse($payment->paid_at) : $payment->created_at)->format('H:i · j M Y') }}</span>
      </div>
      <div class="ln"><span>Received from</span><span>{{ $bill->subscriber->name }}</span></div>
      <div class="ln"><span>For bill</span><span>{{ $bill->number }} · {{ $bill->period_label }}</span></div>
      <div class="ln"><span>Method</span><span>{{ $payment->method_label }}</span></div>
      @if($payment->reference)
        <div class="ln"><span>Transaction ID</span><span>{{ $payment->reference }}</span></div>
      @endif
      @if($payment->note)
        <div class="ln"><span>Note</span><span>{{ $payment->note }}</span></div>
      @endif
      <div class="ln tot"><span>Amount</span><span>{{ usd($payment->amount) }}</span></div>
      <div class="ln muted"><span>≈</span><span>{{ lbp($payment->amount) }}</span></div>
      <div class="ln"><span>Remaining on bill</span><span>{{ usd($bill->remaining) }}</span></div>
      <div class="ln muted"><span>Recorded by</span><span>{{ $payment->collector?->name ?? $payment->collected_by ?? 'Office' }}</span></div>
    </div>

    <div class="row">
      <a class="btn primary" href="{{ $payment->whatsapp_receipt_url }}" target="_blank" rel="noopener">
        <svg class="wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Z"/></svg>
        Send receipt on WhatsApp
      </a>
      <button class="btn" type="button" onclick="window.print()">Print</button>
      <a class="btn ghost" href="{{ route('payments.index') }}">Done</a>
    </div>
  </div>
</div>
@endsection
