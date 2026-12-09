@extends('layouts.app')

@section('title', $title)

@section('content')
    <p><a href="{{ route('home') }}">&larr; Home</a></p>
    <div class="card">
        <h1>{{ $title }}</h1>
        <p class="muted">Coming soon.</p>
    </div>
@endsection
