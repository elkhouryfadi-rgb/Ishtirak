<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Ishtirak</title>
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <a href="{{ route('home') }}" class="brand">Ishtirak</a>

        <div class="topbar-user">
            <span>
                {{ auth()->user()->name }}
                @foreach (auth()->user()->getRoleNames() as $role)
                    <span class="badge">{{ \App\Support\Roles::label($role) }}</span>
                @endforeach
            </span>
            <a href="{{ route('password.edit') }}">Change password</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-link">Log out</button>
            </form>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
