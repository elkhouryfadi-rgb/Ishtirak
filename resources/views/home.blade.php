@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Welcome, {{ $user->name }}</h1>
    <p class="muted">
        Logged in as {{ $user->email }}@if ($user->phone) · {{ $user->phone }}@endif ·
        Role: <strong>{{ $roles->map(fn ($r) => \App\Support\Roles::label($r))->implode(', ') ?: 'no role assigned' }}</strong>
    </p>

    <h2>You can open</h2>
    @if ($pages->isEmpty())
        <p class="muted">No pages are available for your role yet.</p>
    @else
        <nav class="page-links">
            @foreach ($pages as $page)
                <a href="{{ url($page['url']) }}">{{ $page['title'] }}</a>
            @endforeach
        </nav>
    @endif
@endsection
