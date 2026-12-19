<!doctype html>
<html lang="en">
<head>
  @include('partials.shell-head')
  <title>@yield('title', 'Ishtirak')</title>
</head>
<body>
<div class="shell">
  @include('partials.payments-sidebar')
  <div class="main">
    @include('partials.shell-top')
    <main class="content">
      @include('partials.flash')
      @yield('content')
    </main>
  </div>
</div>

@include('partials.shell-scripts')
@stack('scripts')
</body>
</html>
