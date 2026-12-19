@props(['variant' => 'info'])

@php
    // Same banners as the dashboard: .banner.ok  .banner.warn  .banner.bad  .banner.info
    $styles = ['success' => 'ok', 'warning' => 'warn', 'danger' => 'bad', 'info' => 'info'];
@endphp

<div {{ $attributes->merge(['class' => "banner {$styles[$variant]}"]) }}><span>{{ $slot }}</span></div>
