@php
    $staff = ['owner', 'office_staff'];

    // [label, route name, icon path, roles that see the link]
    $nav = [
        ['Dashboard',   'dashboard',         'M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z', $staff],
        ['Subscribers', 'subscribers.index', 'M2 21c0-4 3-6 7-6s7 2 7 6M9 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8z', $staff],
        ['Readings',    'readings.index',    'M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zM8 8h8M8 12h5', $staff],
        ['Billing',     'billing.index',     'M6 2h12v20l-3-2-3 2-3-2-3 2zM9 7h6M9 11h6M9 15h4', $staff],
        ['Payments',    'payments.index',    'M2 8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zM12 10a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z', ['owner', 'office_staff', 'collector']],
        ['Tariff',      'tariff',            'M12 3v3M12 18v3M4.2 7.5l2.6 1.5M17.2 15l2.6 1.5M4.2 16.5 6.8 15M17.2 9l2.6-1.5M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z', $staff],
    ];

    $user = auth()->user();
    $links = $user ? array_filter($nav, fn ($item) => $user->hasAnyRole($item[3])) : [];
    $cycle = $cycle ?? null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Ishtirak' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
<div class="flex min-h-screen flex-col md:flex-row">

    <aside class="sticky top-0 z-20 flex items-center gap-2 overflow-x-auto bg-navy px-3 py-2 text-slate-300
                  md:h-screen md:w-60 md:flex-none md:flex-col md:items-stretch md:gap-5 md:overflow-visible md:py-5">
        <div class="flex items-center gap-2.5 px-2 font-display text-xl font-bold text-white">
            <span class="grid size-8 flex-none place-items-center rounded-lg bg-brand">
                <svg viewBox="0 0 24 24" class="size-[18px] fill-navy"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg>
            </span>
            <span class="hidden md:inline">Ishtirak</span>
        </div>

        <nav class="flex gap-0.5 md:flex-col">
            @foreach ($links as [$label, $routeName, $path])
                @php $exists = Route::has($routeName); $active = $exists && request()->routeIs($routeName); @endphp
                <a href="{{ $exists ? route($routeName) : '#' }}"
                   @if ($active) aria-current="page" @endif
                   class="flex items-center gap-2.5 whitespace-nowrap rounded-lg px-2.5 py-2 text-sm font-medium transition hover:bg-white/10
                          {{ $active ? 'bg-white/10 text-white shadow-[inset_3px_0_0_var(--color-brand)]' : '' }} {{ $exists ? '' : 'opacity-40' }}">
                    <svg viewBox="0 0 24 24" class="size-4 flex-none fill-none stroke-current stroke-2"><path d="{{ $path }}"/></svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex flex-wrap items-center gap-3 border-b border-line bg-card px-4 py-3 md:px-6">
            <span class="inline-flex items-center gap-2 rounded-full border border-line px-3 py-1 font-display text-xs font-semibold">
                @if ($cycle)
                    <span class="size-2 rounded-full {{ $cycle['status'] === 'billed' ? 'bg-success' : 'bg-warning' }}"></span>
                    Cycle: {{ $cycle['period'] }} &middot; {{ $cycle['status'] === 'billed' ? 'Billed' : 'Reading' }}
                @else
                    <span class="size-2 rounded-full bg-slate-400"></span>
                    Cycle: no period yet
                @endif
            </span>

            @if ($user)
                <div class="ml-auto flex items-center gap-3">
                    <span class="text-sm font-semibold">{{ $user->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-ui.button type="submit" size="sm">Log out</x-ui.button>
                    </form>
                </div>
            @endif
        </header>

        <main class="mx-auto flex w-full max-w-5xl flex-col gap-5 px-4 py-6 pb-12 md:px-6">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>