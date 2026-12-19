@php
    $toConfirm = \App\Models\PaymentSubmission::pending()->count();
    $icons = [
        'dashboard' => 'dash', 'customers' => 'subs', 'routes' => 'route', 'readings' => 'read',
        'billing' => 'bill', 'payments' => 'pay', 'prices' => 'tar', 'signup' => 'user-add', 'my-routes' => 'route',
    ];
@endphp

<aside class="side">
  <div class="brand">
    <div class="logo"><svg viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg></div>
    <span>Ishtirak</span>
  </div>
  <div class="op">{{ config('ishtirak.operator') }}<br>{{ config('ishtirak.town') }}</div>

  {{-- Same menu as the rest of the app (config/pages.php) --}}
  <nav class="nav">
    @foreach (\App\Support\Navigation::items(auth()->user()) as $item)
      <a href="{{ $item['url'] }}" class="{{ $item['active'] ? 'on' : '' }}" @if($item['active']) aria-current="page" @endif>
        @isset($icons[$item['key']]) <x-icon :name="$icons[$item['key']]" /> @endisset
        <span>{{ $item['title'] }}</span>
        @if ($item['key'] === 'payments' && $toConfirm)
          <span class="badge" title="Transfers to confirm">{{ $toConfirm }}</span>
        @endif
      </a>
    @endforeach
  </nav>

  <div class="side-foot"><a href="{{ route('home') }}">Home</a> · <a href="{{ route('password.edit') }}">Password</a></div>
</aside>
