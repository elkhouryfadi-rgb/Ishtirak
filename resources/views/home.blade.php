@extends('layouts.payments')

@section('title', 'Home · Ishtirak')

@section('content')
    <div class="pagehead">
        <div>
            <span class="eyebrow">Home</span>
            <h1>Welcome, {{ $user->name }}</h1>
            <p class="muted">
                Logged in as {{ $user->email }}@if ($user->phone) · {{ $user->phone }}@endif ·
                Role: <strong>{{ $roles->map(fn ($r) => \App\Support\Roles::label($r))->implode(', ') ?: 'no role assigned' }}</strong>
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-h"><h2>You can open</h2></div>
        @if ($pages->isEmpty())
            <p class="muted">No pages are available for your role yet.</p>
        @else
            <nav class="tiles">
                @foreach ($pages as $page)
                    <a href="{{ url($page['url']) }}">{{ $page['title'] }}</a>
                @endforeach
            </nav>
        @endif
    </div>
@endsection
