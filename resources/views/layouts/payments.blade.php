<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <title>@yield('title', 'Ishtirak')</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%23e09200'/%3E%3Cpath d='M13 3 5 14h6l-1 7 8-11h-6z' fill='%231d1300'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap">
  <link rel="stylesheet" href="{{ asset('css/payments.css') }}">
</head>
<body>
<div class="shell">
  @include('partials.payments-sidebar')
  <div class="main">
    <header class="top">
      @if ($cycle ?? null)
        <span class="cycle"><span class="dot {{ $cycle['status'] === 'billed' ? 'ok' : 'warn' }}"></span>Cycle: {{ $cycle['period'] }} · {{ $cycle['status'] === 'billed' ? 'Billed' : 'Reading' }}</span>
      @else
        <span class="cycle"><span class="dot"></span>Cycle: no period yet</span>
      @endif
      @auth
        @php $me = auth()->user(); @endphp
        <div class="user">
          <div class="who" style="text-align:right">
            <b>{{ $me->name }}</b>
            <div class="muted small">{{ $me->getRoleNames()->map(fn ($r) => \App\Support\Roles::label($r))->implode(', ') }}</div>
          </div>
          <div class="av">{{ collect(explode(' ', $me->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</div>
          <form method="POST" action="{{ route('logout') }}" style="margin-left:8px">
            @csrf
            <button type="submit" class="btn">Log out</button>
          </form>
        </div>
      @endauth
    </header>
    <main class="content">
      @include('partials.flash')
      @yield('content')
    </main>
  </div>
</div>

<script>
  // Clickable rows: <tr class="click" data-href="...">
  document.addEventListener('click', e => {
    const row = e.target.closest('tr[data-href]');
    if (row && !e.target.closest('a,button,input,select,form')) location.href = row.dataset.href;
  });
  // Copy buttons: <button data-copy="...">
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-copy]'); if (!b) return;
    const done = () => { const t = b.textContent; b.textContent = 'Copied'; setTimeout(() => b.textContent = t, 1500); };
    if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(done, () => prompt('Copy:', b.dataset.copy));
    else prompt('Copy:', b.dataset.copy);
  });
  setTimeout(() => document.querySelector('.toast')?.remove(), 3000);
</script>
@stack('scripts')
</body>
</html>
