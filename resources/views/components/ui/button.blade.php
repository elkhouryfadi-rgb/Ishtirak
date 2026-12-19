@props(['variant' => 'secondary', 'size' => 'md'])

@php
    // Same buttons as the dashboard: .btn  .btn.primary  .btn.ghost  .btn.danger  .btn.sm
    $variants = ['primary' => 'primary', 'secondary' => '', 'ghost' => 'ghost', 'danger' => 'danger'];
    $sizes = ['md' => '', 'sm' => 'sm'];
@endphp

<button {{ $attributes->merge(['type' => 'button', 'class' => trim("btn {$variants[$variant]} {$sizes[$size]}")]) }}>{{ $slot }}</button>
