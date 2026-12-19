{{-- Same layout as everything else (components/layouts/app). Kept so existing pages that name this layout keep working. --}}
<x-layouts.app :title="$title ?? null">
    {{ $slot }}
</x-layouts.app>
