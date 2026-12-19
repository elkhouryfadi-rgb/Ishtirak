@extends('layouts.payments')
@section('title', 'Record payment · ' . $bill->subscriber->name)

@section('content')
@php
    $type     = old('type', 'cash');
    $provider = old('provider', 'whish');
@endphp
<div class="page-narrow">
  <a class="back" href="{{ route('payments.index') }}">← Payments</a>

  <form class="card" method="POST" action="{{ route('payments.store', $bill) }}">
    @csrf
    <div class="card-h">
      <div><span class="eyebrow">{{ $bill->number }} · {{ $bill->month }}</span><h2>Record payment · {{ $bill->subscriber->name }}</h2></div>
    </div>

    <div class="paper">
      <div class="ln"><span>Total</span><span>{{ usd($bill->total) }}</span></div>
      <div class="ln"><span>Paid so far</span><span>{{ usd($bill->paid) }}</span></div>
      <div class="ln tot"><span>Left to pay</span><span>{{ usd($bill->left) }}</span></div>
      <div class="ln muted"><span>≈</span><span>{{ lbp($bill->left) }}</span></div>
    </div>

    <div>
      <span class="eyebrow">Payment method</span>
      <div class="methods" style="margin-top:8px">
        <label class="method">
          <input type="radio" name="type" value="cash" @checked($type === 'cash')>
          <div><b>Cash</b><span>Paid to the collector in person</span></div>
        </label>
        <label class="method">
          <input type="radio" name="type" value="transfer" @checked($type === 'transfer')>
          <div><b>Whish / OMT</b><span>Money transfer, needs a reference</span></div>
        </label>
      </div>
    </div>

    <div class="form" id="transfer-fields" @if($type !== 'transfer') hidden @endif>
      <div style="grid-column:1/-1">
        <div class="pp-copy" data-number="whish" @if($provider !== 'whish') hidden @endif>
          <div>
            <span class="muted small">Whish number · {{ config('ishtirak.whish_name') }}</span><br>
            <b>{{ config('ishtirak.whish_number') }}</b>
          </div>
          <button type="button" class="btn sm" data-copy="{{ preg_replace('/\s/', '', config('ishtirak.whish_number')) }}">Copy</button>
        </div>
        <div class="pp-copy" data-number="omt" @if($provider !== 'omt') hidden @endif>
          <div>
            <span class="muted small">OMT · {{ config('ishtirak.omt_name') }}</span><br>
            <b>{{ config('ishtirak.omt_phone') }}</b>
          </div>
          <button type="button" class="btn sm" data-copy="{{ preg_replace('/\s/', '', config('ishtirak.omt_phone')) }}">Copy</button>
        </div>
      </div>

      <label class="f" for="provider">Service
        <select id="provider" name="provider">
          <option value="whish" @selected($provider === 'whish')>Whish</option>
          <option value="omt" @selected($provider === 'omt')>OMT</option>
        </select>
      </label>
      <label class="f" for="reference">Transfer number
        <input class="mono" id="reference" name="reference" value="{{ old('reference') }}" placeholder="e.g. WH-558201">
      </label>
    </div>

    <label class="f" for="amount">Amount received (USD)
      <div class="row" style="flex-wrap:nowrap">
        <input class="mono" id="amount" name="amount" type="number" step="0.01" min="0.01" max="{{ $bill->left }}"
               value="{{ old('amount', number_format($bill->left, 2, '.', '')) }}" style="flex:1" required>
        <button class="btn sm" type="button" id="full" data-left="{{ number_format($bill->left, 2, '.', '') }}">Full amount</button>
      </div>
    </label>

    <div><button class="btn primary" type="submit">Save payment</button></div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  const fields = document.getElementById('transfer-fields');
  const sync = () => fields.hidden = document.querySelector('input[name=type]:checked').value !== 'transfer';
  document.querySelectorAll('input[name=type]').forEach(r => r.addEventListener('change', sync));

  const provider = document.getElementById('provider');
  const showNumber = () => document.querySelectorAll('[data-number]')
    .forEach(el => el.hidden = el.dataset.number !== provider.value);
  provider.addEventListener('change', showNumber);
  showNumber();

  document.getElementById('full').addEventListener('click', e => {
    document.getElementById('amount').value = e.target.dataset.left;
  });
</script>
@endpush