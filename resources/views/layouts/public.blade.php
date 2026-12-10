<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#161b25">
  <title>@yield('title', config('ishtirak.operator'))</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%23e09200'/%3E%3Cpath d='M13 3 5 14h6l-1 7 8-11h-6z' fill='%231d1300'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap">
  <link rel="stylesheet" href="{{ asset('css/payments.css') }}">
</head>
<body class="pp">
  <header class="pp-top">
    <div class="pp-top-in">
      <div class="logo"><svg viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg></div>
      <div>
        <b>{{ config('ishtirak.operator') }}</b>
        <div class="pp-top-sub">Generator subscription · {{ config('ishtirak.town') }}</div>
      </div>
    </div>
  </header>

  <main class="pp-wrap">
    @yield('content')
  </main>

  <script>
    // Copy buttons: <button data-copy="70 000 111">
    document.addEventListener('click', e => {
      const b = e.target.closest('[data-copy]'); if (!b) return;
      const done = () => { const t = b.textContent; b.textContent = 'Copied'; setTimeout(() => b.textContent = t, 1500); };
      if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(done, () => prompt('Copy:', b.dataset.copy));
      else prompt('Copy:', b.dataset.copy);
    });
  </script>
  @stack('scripts')
</body>
</html>
