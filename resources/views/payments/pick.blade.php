@extends('layouts.payments')
@section('title', 'Record payment · Ishtirak')

@section('content')
<div class="pagehead">
  <div><span class="eyebrow">{{ ($cycle ?? null) ? \Illuminate\Support\Carbon::createFromFormat("Y-m", $cycle["period"])->format("M Y") : "" }}</span><h1>Record payment</h1><p class="muted">Choose the subscriber who is paying.</p></div>
</div>

<form class="filters" method="GET" action="{{ route('payments.pick') }}">
  <input name="q" value="{{ $q }}" placeholder="Search name, phone, building or bill number" autofocus>
  <button class="btn" type="submit">Search</button>
</form>

<div class="tbl"><table>
  <thead><tr><th>Subscriber</th><th>Bill</th><th class="num">Total</th><th class="num">Left</th><th>Status</th><th></th></tr></thead>
  <tbody>
    @forelse($bills as $b)
      <tr class="click" data-href="{{ route('payments.create', $b) }}">
        <td><b>{{ $b->subscriber->name }}</b><div class="sub">{{ $b->subscriber->building }} · {{ $b->subscriber->phone }}</div></td>
        <td class="mono small">{{ $b->number }}</td>
        <td class="num">{{ usd($b->total) }}</td>
        <td class="num"><b>{{ usd($b->left) }}</b></td>
        <td><x-chip :status="$b->pay_status" :label="$b->pay_status_label" /></td>
        <td><a class="btn sm primary" href="{{ route('payments.create', $b) }}">Record</a></td>
      </tr>
    @empty
      <tr><td colspan="6" class="muted">{{ $q ? 'No open bill matches "' . $q . '".' : 'All bills are paid.' }}</td></tr>
    @endforelse
  </tbody>
</table></div>
@endsection