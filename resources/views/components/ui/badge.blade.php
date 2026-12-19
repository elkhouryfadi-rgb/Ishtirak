@props(['variant' => 'neutral']) {{-- success | warning | danger | info | neutral --}}

@php
    // Same chips as the dashboard: .chip.ok  .chip.warn  .chip.bad  .chip.info  .chip.neu
    $styles = ['success' => 'ok', 'warning' => 'warn', 'danger' => 'bad', 'info' => 'info', 'neutral' => 'neu'];
@endphp

<span {{ $attributes->merge(['class' => "chip {$styles[$variant]}"]) }}>{{ $slot }}</span>
