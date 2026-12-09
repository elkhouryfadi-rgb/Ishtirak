@props(['variant' => 'secondary', 'size' => 'md'])

@php
    $variants = [
        'primary'   => 'bg-brand text-navy border border-brand hover:brightness-95',
        'secondary' => 'bg-card text-navy border border-line hover:border-muted',
        'ghost'     => 'bg-transparent text-navy border border-transparent hover:bg-slate-100',
        'danger'    => 'bg-card text-danger border border-line hover:bg-danger-bg',
    ];
    $sizes = ['md' => 'px-4 py-2 text-sm', 'sm' => 'px-3 py-1.5 text-xs'];
@endphp

<button {{ $attributes->merge(['type' => 'button', 'class' => "inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-btn font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy disabled:cursor-not-allowed disabled:opacity-45 {$variants[$variant]} {$sizes[$size]}"]) }}>
    {{ $slot }}
</button>