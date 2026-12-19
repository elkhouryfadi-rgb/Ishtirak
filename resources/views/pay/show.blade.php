@extends('layouts.public')
@section('title', $bill->month . ' bill · ' . config('ishtirak.operator'))

@php
    $s        = $bill->subscriber;
    $isPaid   = $bill->left < 0.005;
    $type     = 'transfer';   // default option shown first
    $provider = old('provider', 'whish');
    $leftStr  = number_format($bill->left, 2, '.', '');
    $officeWa = wa_link(config('ishtirak.phone'), "Hello, this is {$s->name} ({$s->code}, {$s->building}). About my {$bill->month} bill {$bill->number}: ");
    $visitWa  = wa_link(config('ishtirak.phone'), "Hello, this is {$s->name} ({$s->code}, {$s->building}). I'd like to pay my {$bill->month} bill (" . usd($bill->left) . ") in cash. When can the collector pass by?");
@endphp

@section('content')

{{-- ============ BILL SUMMARY ============ --}}
<section class="pp-hero">
  <div class="pp-meta">
    <div>
      <span class="eyebrow">{{ $bill->month }} bill</span>
      <h1 class="pp-name">{{ $s->name }}</h1>
      <div class="muted small">{{ $s->building }} · Subscriber {{ $s->code }}</div>
    </div>
    @if($isPaid)
      <span class="chip ok">Paid</span>
    @elseif($pending)
      <span class="chip info">Checking transfer</span>
    @elseif($bill->paid > 0)
      <span class="chip warn">Partially paid</span>
    @else
      <span class="chip neu">Unpaid</span>
    @endif
  </div>

  <div class="pp-due">
    <span class="muted small">{{ $isPaid ? 'Amount paid' : ($bill->paid > 0 ? 'Left to pay' : 'Amount due') }}</span>
    <div class="pp-amount">{{ $isPaid ? usd($bill->total) : usd($bill->left) }}</div>
    <div class="pp-lbp">≈ {{ lbp($isPaid ? $bill->total : $bill->left) }}</div>
  </div>

  @if($bill->paid > 0 && !$isPaid)
    <div>
      <div class="bar"><i style="width: {{ round($bill->paid / $bill->total * 100) }}%"></i></div>
      <div class="pp-meta small muted" style="margin-top:6px"><span>Paid {{ usd($bill->paid) }}</span><span>Total {{ usd($bill->total) }}</span></div>
    </div>
  @endif

  @if(!$isPaid && $bill->due_date)
    <div class="pp-dueline">Please pay by <b>{{ $bill->due_date->format('j F Y') }}</b></div>
  @endif
</section>

{{-- ============ MESSAGES ============ --}}
@if(session('error'))
  <div class="pp-state bad"><div><b>Can't submit</b><p class="small">{{ session('error') }}</p></div></div>
@endif

@if($isPaid)
  <div class="pp-state ok">
    <span class="pp-state-ic">✓</span>
    <div><b>Thank you, your bill is fully paid.</b><p class="small">Nothing more to pay for {{ $bill->month }}.</p></div>
  </div>

@elseif($pending)
  <div class="pp-state wait">
    <span class="pp-state-ic">⏳</span>
    <div>
      <b>{{ session('sent') ? 'Thank you! We got your payment details.' : 'Your transfer is being checked.' }}</b>
      <p class="small">
        {{ $pending->method_label }} · {{ usd($pending->amount) }} · Transfer no. <span class="mono">{{ $pending->reference }}</span><br>
        {{ config('ishtirak.operator') }} will confirm it once they see it in their account, usually the same day. Come back to this page to check.
      </p>
    </div>
  </div>

@elseif($rejected)
  <div class="pp-state bad">
    <span class="pp-state-ic">!</span>
    <div>
      <b>We couldn't find your last transfer.</b>
      <p class="small">{{ $rejected->method_label }} · transfer no. <span class="mono">{{ $rejected->reference }}</span>. Please check the number and send it again, or <a href="{{ $officeWa }}" target="_blank" rel="noopener">message us on WhatsApp</a>.</p>
    </div>
  </div>
@endif

{{-- ============ BILL DETAILS ============ --}}
<details class="pp-card pp-details" @if($isPaid) open @endif>
  <summary><span>Bill details</span><span class="muted small mono">{{ $bill->number }}</span></summary>
  <div class="paper" style="margin-top:12px">
    @if($s->plan === 'metered')
      <div class="ln"><span>Previous reading</span><span>{{ $bill->prev_reading }}</span></div>
      <div class="ln"><span>Current reading</span><span>{{ $bill->curr_reading }}</span></div>
      <div class="ln"><span>Consumption</span><span>{{ $bill->kwh }} kWh</span></div>
      <div class="ln"><span>{{ $bill->kwh }} × {{ usd($bill->rate) }}</span><span>{{ usd($bill->kwh * $bill->rate) }}</span></div>
      <div class="ln"><span>Monthly fee</span><span>{{ usd($bill->fee) }}</span></div>
    @else
      <div class="ln"><span>Plan</span><span>{{ $s->amps }}A fixed</span></div>
      <div class="ln"><span>{{ $s->amps }} × {{ usd($bill->amp_rate) }}</span><span>{{ usd($bill->base) }}</span></div>
    @endif
    @if($bill->arrears > 0)
      <div class="ln adj"><span>Unpaid from earlier months</span><span>{{ usd($bill->arrears) }}</span></div>
    @endif
    <div class="ln tot"><span>Total</span><span>{{ usd($bill->total) }}</span></div>
    @if($bill->paid > 0)
      <div class="ln"><span>Paid</span><span>{{ usd(-$bill->paid) }}</span></div>
      <div class="ln tot"><span>Left to pay</span><span>{{ usd($bill->left) }}</span></div>
    @endif
  </div>
</details>

{{-- ============ HOW TO PAY ============ --}}
@if(!$isPaid && !$pending)
<section class="pp-section">
  <h2>How would you like to pay?</h2>

  <div class="pp-options" role="radiogroup" aria-label="Payment method">
    <label class="pp-opt">
      <input type="radio" name="pp_type" value="transfer" @checked($type === 'transfer')>
      <span class="pp-icon">
        <svg viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2.5"/><path d="M10 18h4"/></svg>
      </span>
      <span><b>Whish / OMT</b><span>Send from your phone or an OMT shop</span></span>
    </label>
    <label class="pp-opt">
      <input type="radio" name="pp_type" value="cash" @checked($type === 'cash')>
      <span class="pp-icon">
        <svg viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9.5v5M18 9.5v5"/></svg>
      </span>
      <span><b>Cash</b><span>Pay the collector or at our office</span></span>
    </label>
  </div>

  {{-- ---- Whish / OMT ---- --}}
  <div class="pp-card pp-panel" data-panel="transfer" @if($type !== 'transfer') hidden @endif>
    <div class="pp-seg" role="radiogroup" aria-label="Transfer service">
      <label><input type="radio" name="pp_provider" value="whish" @checked($provider === 'whish')><i class="dot-whish"></i>Whish</label>
      <label><input type="radio" name="pp_provider" value="omt" @checked($provider === 'omt')><i class="dot-omt"></i>OMT</label>
    </div>

    <ol class="pp-steps" data-provider="whish" @if($provider !== 'whish') hidden @endif>
      <li><div>Open the <b>Whish Money</b> app and tap <b>Send money</b>.</div></li>
      <li>
        <div>Send to this number:
          <div class="pp-copy"><div><b>{{ config('ishtirak.whish_number') }}</b><div class="muted small">{{ config('ishtirak.whish_name') }}</div></div>
            <button type="button" class="btn sm" data-copy="{{ preg_replace('/\s/', '', config('ishtirak.whish_number')) }}">Copy</button></div>
        </div>
      </li>
      <li>
        <div>Send this amount:
          <div class="pp-copy"><b>{{ usd($bill->left) }}</b><button type="button" class="btn sm" data-copy="{{ $leftStr }}">Copy</button></div>
        </div>
      </li>
      <li><div>Write the <b>transaction number</b> Whish gives you in the form below.</div></li>
    </ol>

    <ol class="pp-steps" data-provider="omt" @if($provider !== 'omt') hidden @endif>
      <li><div>Go to any <b>OMT</b> branch, or use the <b>OMT Pay</b> app.</div></li>
      <li>
        <div>Send to:
          <div class="pp-copy"><div><b>{{ config('ishtirak.omt_name') }}</b><div class="muted small mono">{{ config('ishtirak.omt_phone') }}</div></div>
            <button type="button" class="btn sm" data-copy="{{ config('ishtirak.omt_name') }} {{ config('ishtirak.omt_phone') }}">Copy</button></div>
        </div>
      </li>
      <li>
        <div>Send this amount:
          <div class="pp-copy"><b>{{ usd($bill->left) }}</b><button type="button" class="btn sm" data-copy="{{ $leftStr }}">Copy</button></div>
        </div>
      </li>
      <li><div>Write the <b>reference number</b> on your OMT receipt in the form below.</div></li>
    </ol>

    <form class="pp-form" method="POST" action="{{ route('pay.store', $bill->public_code) }}">
      @csrf
      <input type="hidden" name="provider" value="{{ $provider }}" id="provider">

      <div class="pp-form-h">
        <b>I've sent the money</b>
        <span class="muted small">Tell us so we can confirm it</span>
      </div>

      @if($errors->any())
        <div class="banner warn"><ul class="errors">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif

      <label class="f" for="reference">Transfer number
        <input class="pp-input" id="reference" name="reference" value="{{ old('reference') }}" placeholder="e.g. 4821 7730" autocomplete="off" required>
      </label>

      <div class="form">
        <label class="f" for="amount">Amount sent (USD)
          <input class="pp-input" id="amount" name="amount" type="number" step="0.01" min="1" max="{{ $leftStr }}" value="{{ old('amount', $leftStr) }}" inputmode="decimal" required>
        </label>
        <label class="f" for="payer_phone">Your phone <span class="muted">(optional)</span>
          <input class="pp-input" id="payer_phone" name="payer_phone" value="{{ old('payer_phone', $s->phone) }}" inputmode="tel">
        </label>
      </div>

      <button class="btn primary block" type="submit">Send for confirmation</button>
      <p class="muted small pp-center">Your bill shows as paid once {{ config('ishtirak.operator') }} confirms they received the money.</p>
    </form>
  </div>

  {{-- ---- Cash ---- --}}
  <div class="pp-card pp-panel" data-panel="cash" @if($type !== 'cash') hidden @endif>
    <ol class="pp-steps">
      <li><div><b>The collector comes to you.</b> {{ config('ishtirak.collector') }} passes by {{ $s->building }} during the collection days. Have <b>{{ usd($bill->left) }}</b> ready (≈ {{ lbp($bill->left) }}).</div></li>
      <li><div><b>Or pay at our office</b><br><span class="muted">{{ config('ishtirak.address') }}<br>{{ config('ishtirak.hours') }}</span></div></li>
      <li><div>You get a receipt, and this page updates to <b>Paid</b>.</div></li>
    </ol>
    <a class="btn block" href="{{ $visitWa }}" target="_blank" rel="noopener">
      <svg class="wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.2.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>
      Ask the collector to pass by
    </a>
  </div>
</section>
@endif

{{-- ============ RECEIPTS ============ --}}
@if($confirmed->isNotEmpty())
<section class="pp-card">
  <h2 style="margin-bottom:10px">Payments received</h2>
  <div class="pp-receipts">
    @foreach($confirmed as $p)
      <div class="pp-receipt">
        <div><b>{{ usd($p->amount) }}</b> <span class="chip {{ $p->method }}">{{ $p->method_label }}</span>
          <div class="muted small">{{ ($p->confirmed_at ?? $p->created_at)->format('j M Y') }} · Receipt {{ $p->receipt_no }}</div></div>
        <span class="chip ok">Confirmed</span>
      </div>
    @endforeach
  </div>
</section>
@endif

{{-- ============ HELP ============ --}}
<footer class="pp-foot">
  <span>Questions about your bill?</span>
  <div class="row" style="justify-content:center">
    <a class="btn sm" href="{{ $officeWa }}" target="_blank" rel="noopener">WhatsApp us</a>
    <a class="btn sm" href="tel:+961{{ ltrim(preg_replace('/\D/', '', config('ishtirak.phone')), '0') }}">Call {{ config('ishtirak.phone') }}</a>
  </div>
  <span>{{ config('ishtirak.operator') }} · {{ config('ishtirak.address') }}</span>
</footer>
@endsection

@push('scripts')
<script>
  // Switch between Whish/OMT and Cash
  document.querySelectorAll('input[name=pp_type]').forEach(r => r.addEventListener('change', () => {
    document.querySelectorAll('[data-panel]').forEach(p => p.hidden = p.dataset.panel !== r.value);
  }));
  // Switch between Whish and OMT instructions
  document.querySelectorAll('input[name=pp_provider]').forEach(r => r.addEventListener('change', () => {
    document.querySelectorAll('[data-provider]').forEach(p => p.hidden = p.dataset.provider !== r.value);
    document.getElementById('provider').value = r.value;
  }));
</script>
@endpush
