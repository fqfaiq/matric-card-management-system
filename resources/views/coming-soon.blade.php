@extends('layouts.app')

@section('title', $title ?? 'Coming Soon')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm" style="max-width: 600px; margin: 0 auto;">
        <div class="card-body text-center">
            <h3>{{ $title }}</h3>
            <p class="text-muted mb-4">This feature will be ported from your FYP project next.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Return to Home</a>
        </div>
    </div>
</div>
@endsection
