@extends('layouts.payments')
@section('title', 'Payments · Ishtirak')

@section('content')
<div class="pagehead">
  <div>
    <span class="eyebrow">{{ ($cycle ?? null) ? \Illuminate\Support\Carbon::createFromFormat("Y-m", $cycle["period"])->format("M Y") . " cycle" : "No cycle yet" }}</span>
    <h1>Payments</h1>
    <p class="muted">{{ $openCount }} open · {{ usd($toCollect) }} to collect</p>
  </div>
<a class="btn primary" href="{{ route('payments.pick') }}">+ Record payment</a>
</div>

{{-- ========== Transfers sent by subscribers, waiting for confirmation ========== --}}
@if($toCheck->isNotEmpty())
  <div class="card" id="to-check" style="border-color:var(--accent)">
    <div class="card-h">
      <div><h2>Transfers to confirm</h2><p class="muted small">Check that each transfer arrived in your Whish / OMT account before confirming.</p></div>
      <span class="chip info">{{ $toCheck->count() }} waiting</span>
    </div>
    <div class="tbl"><table>
      <thead><tr>
        <th>Sent</th><th>Subscriber</th><th>Service</th><th>Transfer no.</th><th class="num">Amount</th><th class="num">Bill left</th><th></th>
      </tr></thead>
      <tbody>
        @foreach($toCheck as $p)
          <tr>
            <td class="mono small">{{ $p->created_at->format('j M · H:i') }}</td>
            <td><b>{{ $p->bill->subscriber->name }}</b><div class="sub">{{ $p->payer_phone ?: $p->bill->subscriber->phone }}</div></td>
            <td><span class="chip {{ $p->method }}">{{ $p->method_label }}</span></td>
            <td class="mono">{{ $p->reference }}
              <button type="button" class="btn sm ghost" data-copy="{{ $p->reference }}" aria-label="Copy transfer number">Copy</button></td>
            <td class="num"><b>{{ usd($p->amount) }}</b></td>
            <td class="num">{{ usd($p->bill->left) }}</td>
            <td style="white-space:nowrap">
              <form class="inline" method="POST" action="{{ route('payments.confirm', $p) }}">
                @csrf
                <button class="btn sm primary" type="submit">Confirm</button>
              </form>
              <form class="inline" method="POST" action="{{ route('payments.reject', $p) }}"
                    onsubmit="return confirm('Mark this transfer as not received? The subscriber will be asked to check it.')">
                @csrf
                <button class="btn sm danger" type="submit">Not received</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table></div>
  </div>
@endif

{{-- ========== Bills ========== --}}
<div class="card">
  <div class="card-h">
    <h2>Bills</h2>
    <span class="muted small">Send each subscriber their payment link on WhatsApp</span>
  </div>
  <div class="tbl"><table>
    <thead><tr>
      <th>Bill</th><th>Subscriber</th><th>Route</th><th class="num">Total</th><th class="num">Paid</th><th class="num">Left</th><th>Status</th><th></th>
    </tr></thead>
    <tbody>
      @foreach($bills as $b)
        <tr>
          <td class="mono small">{{ $b->number }}</td>
          <td><b>{{ $b->subscriber->name }}</b><div class="sub">{{ $b->subscriber->building }} · {{ $b->subscriber->phone }}</div></td>
          <td>{{ $b->subscriber->route_label }}</td>
          <td class="num">{{ usd($b->total) }}</td>
          <td class="num">{{ usd($b->paid) }}</td>
          <td class="num"><b>{{ usd($b->left) }}</b></td>
          <td><x-chip :status="$b->pay_status" :label="$b->pay_status_label" /></td>
          <td style="white-space:nowrap">
            @if($b->left > 0.005)
              @hasanyrole('owner|office_staff|collector')
                <a class="btn sm primary" href="{{ route('payments.create', $b) }}">Record</a>
              @endhasanyrole
              <a class="btn sm ghost" href="{{ $b->whatsapp_url }}" target="_blank" rel="noopener" title="Send the pay link on WhatsApp">Send</a>
            @endif
            <a class="btn sm ghost" href="{{ $b->public_url }}" target="_blank" rel="noopener" title="Open what the subscriber sees">Preview</a>
            <button type="button" class="btn sm ghost" data-copy="{{ $b->public_url }}">Copy link</button>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
</div>

{{-- ========== History ========== --}}
<div class="card" id="history">
  <div class="card-h">
    <h2>Payment history</h2>
    <div class="row">
      <a class="btn sm {{ !$method ? 'primary' : '' }}" href="{{ route('payments.index') }}#history">All</a>
      @foreach(\App\Models\Payment::METHODS as $key => $label)
        <a class="btn sm {{ $method === $key ? 'primary' : '' }}" href="{{ route('payments.index', ['method' => $key]) }}#history">{{ $label }}</a>
      @endforeach
    </div>
  </div>

  @if($history->isNotEmpty())
    <div class="tbl"><table>
      <thead><tr>
        <th>Receipt</th><th>Date</th><th>Subscriber</th><th>Method</th><th>Reference</th><th>From</th><th class="num">Amount</th><th>Status</th>
      </tr></thead>
      <tbody>
        @foreach($history as $p)
          <tr class="click" data-href="{{ route('payments.show', $p) }}">
            <td class="mono small">{{ $p->receipt_no }}</td>
            <td class="mono small">{{ $p->created_at->format('j M · H:i') }}</td>
            <td>{{ $p->bill->subscriber->name }}</td>
            <td><span class="chip {{ $p->method }}">{{ $p->method_label }}</span></td>
            <td class="mono small">{{ $p->reference ?? '—' }}</td>
            <td class="small">{{ $p->source === 'subscriber' ? 'Pay page' : ($p->collected_by ?? 'Office') }}</td>
            <td class="num">{{ usd($p->amount) }}</td>
            <td><span class="chip {{ $p->status_chip }}">{{ $p->status_label }}</span></td>
          </tr>
        @endforeach
      </tbody>
    </table></div>
  @else
    <p class="muted">No payments {{ $method ? 'by ' . \App\Models\Payment::METHODS[$method] : '' }} yet.</p>
  @endif
</div>
@endsection
