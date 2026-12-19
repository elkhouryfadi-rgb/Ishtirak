<!doctype html>
<html lang="en">
<head>
    @include('partials.shell-head')
    <title>Log in · Ishtirak</title>
</head>
<body>
    <main class="login">
        <div class="login-card">
            <div class="brand">
                <div class="logo"><svg viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg></div>
                <span>Ishtirak</span>
            </div>
            <p class="muted">Log in to your account</p>

            @if ($errors->any())
                <div class="banner bad">{{ $errors->first() }}</div>
            @endif

            @if (session('success'))
                <div class="banner ok">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="stack" novalidate>
                @csrf

                <div class="field">
                    <label for="login">Email or phone number</label>
                    <input id="login" type="text" name="login" value="{{ old('login') }}"
                           placeholder="name@example.com or 03 123 456"
                           autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password"
                           autocomplete="current-password" required>
                </div>

                <label class="check">
                    <input type="checkbox" name="remember" @checked(old('remember'))> Remember me
                </label>

                <button type="submit" class="btn primary block">Log in</button>
            </form>

            <p class="muted small" style="text-align:center">
                No account? Ask the owner to create one for you.
            </p>
        </div>
    </main>
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
