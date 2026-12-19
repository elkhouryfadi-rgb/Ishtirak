@extends('layouts.payments')

@section('title', 'Sign up a user · Ishtirak')
@section('inline_errors', '1')

@section('content')
    <div class="card narrow">
        <h1>Sign up a user</h1>
        <p class="muted">Create an account for a staff member. Give them their email and password; they can change the password after logging in.</p>

        @if ($pending)
            <div class="banner info">
                <span>
                    A sign-up for <strong>{{ $pending['user']['name'] }}</strong> is waiting for its code.
                    <a href="{{ route('signup.verify') }}">Continue it</a> — or fill in the form below to start a new one.
                </span>
            </div>
        @endif

        @error('code') <div class="banner bad">{{ $message }}</div> @enderror

        <form method="POST" action="{{ route('signup.store') }}" class="stack" novalidate>
            @csrf

            <div class="field @error('name') has-error @enderror">
                <label for="name">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="100" required autofocus>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="grid-2">
                <div class="field @error('email') has-error @enderror">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="off" required>
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field @error('phone') has-error @enderror">
                    <label for="phone">Phone number <span class="muted">(optional)</span></label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="20" placeholder="03 123 456" autocomplete="off">
                    <div class="hint">They can log in with this or their email.</div>
                    @error('phone') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="field @error('role') has-error @enderror">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="" disabled @selected(! old('role'))>Choose a role…</option>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="grid-2">
                <div class="field @error('password') has-error @enderror">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" required>
                    <div class="hint">At least 8 characters, with letters and numbers.</div>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>
            </div>

            <fieldset class="field choice @error('send_code_by') has-error @enderror">
                <legend>Send a 6-digit code to the person by</legend>
                <label class="choice-option">
                    <input type="radio" name="send_code_by" value="email" @checked(old('send_code_by', 'email') === 'email')>
                    <span><strong>Email</strong> <span class="muted">— to the email above</span></span>
                </label>
                <label class="choice-option">
                    <input type="radio" name="send_code_by" value="sms" @checked(old('send_code_by') === 'sms')>
                    <span><strong>SMS</strong> <span class="muted">— to the phone number above</span></span>
                </label>
                <div class="hint">They tell you the code, and you type it in on the next step. The code works for 15 minutes.</div>
                @error('send_code_by') <div class="error">{{ $message }}</div> @enderror
            </fieldset>

            <button type="submit" class="btn primary">Send code</button>
        </form>
    </div>
@endsection
