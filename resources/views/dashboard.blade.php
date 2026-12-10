@extends('layouts.payments')
@section('title', 'Dashboard · Ishtirak')

@section('content')
<div class="pagehead">
  <div><span class="eyebrow">Overview{{ ($cycle ?? null) ? " · " . \Illuminate\Support\Carbon::createFromFormat("Y-m", $cycle["period"])->format("M Y") : "" }}</span><h1>Hello, {{ \Illuminate\Support\Str::before(auth()->user()->name, " ") }}</h1></div>
  <div class="row">
    <a class="btn" href="{{ route('payments.index') }}">Payments</a>
    <a class="btn primary" href="{{ route('payments.pick') }}">+ Record payment</a>
  </div>
</div>

@if($pendingCount)
  <div class="banner wait">
    <span><b>{{ $pendingCount }} {{ Str::plural('transfer', $pendingCount) }} to confirm.</b> Subscribers sent Whish / OMT payments. Check your account, then confirm each one.</span>
    <a class="btn sm primary" href="{{ route('payments.index') }}#to-check">Review</a>
  </div>
@endif

<div class="kpis">
  @foreach($kpis as $k)
    <div class="kpi">
      <span class="eyebrow">{{ $k['label'] }}</span>
      <span class="v">{{ $k['value'] }}</span>
      <span class="muted small">{{ $k['note'] }}</span>
    </div>
  @endforeach
</div>

<div class="cols">
  <div class="card">
    <div class="card-h"><h2>Collected by method</h2><span class="muted small">confirmed payments</span></div>
    @foreach($byMethod as $m)
      <a class="stp" style="text-decoration:none;color:inherit" href="{{ route('payments.index', ['method' => $m['key']]) }}#history">
        <div class="mrow">
          <span class="row" style="gap:8px"><span class="chip {{ $m['key'] }}">{{ $m['label'] }}</span></span>
          <span class="muted small mono">{{ usd($m['amount']) }} · {{ $m['count'] }} {{ Str::plural('payment', $m['count']) }}</span>
        </div>
        <div class="bar"><i class="{{ $m['key'] }}" style="width: {{ $m['percent'] }}%"></i></div>
      </a>
    @endforeach

    <div class="card-h" style="margin-top:6px"><h2>Collection by route</h2></div>
    @foreach($byRoute as $r)
      <div class="stp">
        <div class="mrow"><b>Route {{ $r['route'] }}</b><span class="muted small mono">{{ $r['text'] }}</span></div>
        <div class="bar"><i style="width: {{ $r['percent'] }}%"></i></div>
      </div>
    @endforeach
  </div>

  <div class="card">
    <div class="card-h"><h2>Recent payments</h2><a class="muted small" href="{{ route('payments.index') }}#history">See all</a></div>
    @if($recent->isNotEmpty())
      <div class="log">
        @foreach($recent as $p)
          <div>
            <span class="mono muted">{{ $p->created_at->format('H:i') }}</span>
            <span>
              <b>{{ $p->bill->subscriber->name }}</b> · {{ usd($p->amount) }}
              <span class="chip {{ $p->method }}">{{ $p->method_label }}</span>
              @if($p->status === 'pending') <span class="chip info">To check</span> @endif
            </span>
          </div>
        @endforeach
      </div>
    @else
      <p class="muted">No payments yet.</p>
    @endif
  </div>
</div>
@endsection
