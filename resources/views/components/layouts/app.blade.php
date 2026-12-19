<!doctype html>
<html lang="en">
<head>
  @include('partials.shell-head')
  <title>{{ ($title ?? null) ? $title . ' · Ishtirak' : 'Ishtirak' }}</title>
  @livewireStyles
</head>
<body>
<div class="shell">
  @include('partials.payments-sidebar')
  <div class="main">
    @include('partials.shell-top')
    <main class="content">
      {{ $slot }}
    </main>
  </div>
</div>

@include('partials.shell-scripts')
@livewireScripts
@stack('scripts')
</body>
</html>
