@extends('layouts.payments')

@section('title', 'Enter the code · Ishtirak')
@section('inline_errors', '1')

@section('content')
    <p><a class="back" href="{{ route('signup.create') }}">&larr; Sign up a user</a></p>

    <div class="card tiny">
        <h1>Enter the code</h1>
        <p class="muted">
            We sent a 6-digit code by <strong>{{ $pending['channel'] === 'sms' ? 'SMS' : 'email' }}</strong>
            to <strong>{{ $destination }}</strong> for {{ $pending['user']['name'] }}.
            Ask them for it and type it below. It works for {{ $minutes }} minutes.
        </p>

        @error('code') <div class="banner bad">{{ $message }}</div> @enderror

        <form method="POST" action="{{ route('signup.verify.check') }}" class="stack" novalidate>
            @csrf
            <div class="field @error('code') has-error @enderror">
                <label for="code">6-digit code</label>
                <input id="code" class="code-input" type="text" name="code" inputmode="numeric" pattern="[0-9]*"
                       maxlength="6" autocomplete="one-time-code" placeholder="••••••" required autofocus>
            </div>
            <button type="submit" class="btn primary block">Confirm and create account</button>
        </form>

        <div class="verify-actions">
            <form method="POST" action="{{ route('signup.resend') }}">
                @csrf
                <button type="submit" class="btn-link" id="resend" @disabled($resendWait > 0) data-wait="{{ $resendWait }}">
                    Send a new code
                </button>
                <span class="muted" id="resend-wait">@if ($resendWait > 0) (in {{ $resendWait }}s) @endif</span>
            </form>
            <form method="POST" action="{{ route('signup.cancel') }}">
                @csrf
                <button type="submit" class="btn-link subtle">Cancel sign-up</button>
            </form>
        </div>
    </div>

    <script>
        // Count down until "Send a new code" can be used.
        (function () {
            var btn = document.getElementById('resend');
            var label = document.getElementById('resend-wait');
            var wait = parseInt(btn.dataset.wait, 10) || 0;
            if (wait <= 0) return;
            var timer = setInterval(function () {
                wait--;
                if (wait <= 0) {
                    clearInterval(timer);
                    btn.disabled = false;
                    label.textContent = '';
                } else {
                    label.textContent = '(in ' + wait + 's)';
                }
            }, 1000);
        })();
    </script>
@endsection
