@extends('layouts.payments')

@section('title', 'Change password · Ishtirak')
@section('inline_errors', '1')

@section('content')
    <div class="card narrow">
        <h1>Change password</h1>
        <p class="muted">You can change only your password. To change your name, email or role, ask the owner.</p>

        {{-- Shown for information only: these cannot be edited here. --}}
        <dl class="kv">
            <dt>Name</dt>  <dd>{{ $user->name }}</dd>
            <dt>Email</dt> <dd>{{ $user->email }}</dd>
            <dt>Phone</dt> <dd>{{ $user->phone ?? '—' }}</dd>
        </dl>

        <form method="POST" action="{{ route('password.update') }}" class="stack" novalidate>
            @csrf
            @method('PUT')

            {{-- hidden username helps password managers save the right account --}}
            <input type="hidden" name="username" value="{{ $user->email }}" autocomplete="username">

            <div class="field @error('current_password') has-error @enderror">
                <label for="current_password">Current password</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password" required autofocus>
                @error('current_password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="grid-2">
                <div class="field @error('password') has-error @enderror">
                    <label for="password">New password</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" required>
                    <div class="hint">At least 8 characters, with letters and numbers.</div>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn primary">Save new password</button>
        </form>
    </div>
@endsection
