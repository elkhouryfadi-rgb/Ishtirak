<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Ishtirak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center px-4 antialiased">
    <form method="POST" action="{{ route('login') }}"
          class="flex w-full max-w-md flex-col gap-5 rounded-card border border-line bg-card p-7">
        @csrf

        <div class="flex items-center gap-2.5 font-display text-xl font-bold">
            <span class="grid size-8 place-items-center rounded-lg bg-brand">
                <svg viewBox="0 0 24 24" class="size-[18px] fill-navy"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg>
            </span>
            Ishtirak
        </div>

        <div class="flex flex-col gap-1">
            <h1 class="font-display text-2xl font-bold">Sign in</h1>
            <p class="text-sm text-muted">Generator billing and meter reading.</p>
        </div>

        <label class="flex flex-col gap-1.5 text-xs font-semibold text-muted">
            Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="rounded-btn border border-line bg-canvas px-3 py-2 text-sm font-medium text-navy">
            @error('email') <span class="font-medium text-danger">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5 text-xs font-semibold text-muted">
            Password
            <input type="password" name="password" required autocomplete="current-password"
                   class="rounded-btn border border-line bg-canvas px-3 py-2 text-sm font-medium text-navy">
        </label>

        <label class="flex items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="remember" class="size-4 rounded border-line"> Keep me signed in
        </label>

        <button type="submit"
                class="rounded-btn border border-brand bg-brand px-4 py-2.5 text-sm font-semibold text-navy hover:brightness-95">
            Sign in
        </button>
    </form>
</body>
</html>