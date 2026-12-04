@props(['variant' => 'neutral']) {{-- success | warning | danger | info | neutral --}}

@php
    $styles = [
        'success' => 'bg-success-bg text-success',
        'warning' => 'bg-warning-bg text-warning',
        'danger'  => 'bg-danger-bg text-danger',
        'info'    => 'bg-info-bg text-info',
        'neutral' => 'bg-slate-100 text-muted',
    ];
@endphp

<span {{ $attributes->merge(['class' => "inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 font-display text-xs font-semibold {$styles[$variant]}"]) }}>{{ $slot }}</span>