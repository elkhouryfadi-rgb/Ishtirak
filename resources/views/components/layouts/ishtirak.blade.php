<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Ishtirak' }} - Ishtirak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    {{-- Shared team theme. Every page uses this file, so we all look the same. --}}
    <link rel="stylesheet" href="{{ asset('css/ishtirak-r1.css') }}">
    @livewireStyles
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="logo" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg>
            </span>
            <span>Ishtirak</span>
        </div>
        <nav class="nav" aria-label="Main">
            <a href="{{ url('/home') }}">Home</a>
            <a href="{{ url('/customers') }}" class="{{ request()->is('customers*') ? 'is-active' : '' }}">Customers</a>
            <a href="{{ url('/routes') }}" class="{{ request()->is('routes*') ? 'is-active' : '' }}">Routes</a>
            {{-- Teammates: add your pages here, same <a> pattern. --}}
        </nav>
    </aside>

    <main class="content">
        {{ $slot }}
    </main>
</div>
@livewireScripts
</body>
</html>
