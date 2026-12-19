@extends('layouts.payments')

@section('title', $title . ' · Ishtirak')

@section('content')
    <p><a class="back" href="{{ route('home') }}">&larr; Home</a></p>
    <div class="card">
        <h1>{{ $title }}</h1>
        <p class="muted">Coming soon.</p>
    </div>
@endsection
