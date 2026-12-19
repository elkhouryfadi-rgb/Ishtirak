<?php

// Formatting helpers used by the views (loaded from AppServiceProvider).

if (! function_exists('usd')) {
    function usd(float|int|string|null $n): string
    {
        $n = (float) $n;
        return ($n < 0 ? '−$' : '$') . number_format(abs($n), 2);
    }
}

if (! function_exists('lbp')) {
    // USD → LBP, rounded to the nearest 1,000
    function lbp(float|int|string|null $usd): string
    {
        $rate = config('ishtirak.lbp_rate', 89500);
        return number_format(round(((float) $usd * $rate) / 1000) * 1000) . ' LBP';
    }
}

if (! function_exists('wa_link')) {
    // WhatsApp link for a Lebanese number: "70 112 334" or "03 445 091" → https://wa.me/96170112334?text=...
    function wa_link(?string $phone, string $text = ''): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if (str_starts_with($digits, '00')) $digits = substr($digits, 2);
        if (! str_starts_with($digits, '961')) $digits = '961' . ltrim($digits, '0');

        return 'https://wa.me/' . $digits . ($text !== '' ? '?text=' . rawurlencode($text) : '');
    }
}
