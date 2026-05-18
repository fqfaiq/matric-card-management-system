@extends('layouts.app')

@section('title', 'Application Form')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm" style="max-width: 600px; margin: 0 auto;">
        <div class="card-body text-center">
            <h2>Application Form</h2>
            <p class="alert alert-success">You already submitted your application.</p>
            <a href="{{ route('matric-card.show') }}" class="btn btn-primary mr-2">View Matric Card</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Return to Home</a>
        </div>
    </div>
</div>
@endsection
