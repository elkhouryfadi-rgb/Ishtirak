<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in - Ishtirak</title>
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="auth-page">
        <div class="card auth-card">
            <span class="brand">Ishtirak</span>
            <p class="subtitle">Log in to your account</p>

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}" novalidate>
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

                <button type="submit" class="btn btn-primary btn-block">Log in</button>
            </form>

            <p class="muted" style="text-align:center; font-size:.85rem; margin:1.25rem 0 0;">
                No account? Ask the owner to create one for you.
            </p>
        </div>
    </main>
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
