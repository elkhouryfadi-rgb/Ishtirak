@props(['variant' => 'info'])

@php
    $styles = [
        'success' => 'bg-success-bg text-success',
        'warning' => 'bg-warning-bg text-warning',
        'danger'  => 'bg-danger-bg text-danger',
        'info'    => 'bg-info-bg text-info',
    ];
@endphp

<div {{ $attributes->merge(['class' => "rounded-btn px-4 py-3 text-sm font-medium {$styles[$variant]}"]) }}>{{ $slot }}</div>