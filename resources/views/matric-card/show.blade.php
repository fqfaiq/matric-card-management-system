@extends('layouts.app')

@section('title', 'My Matric Card')

@push('styles')
@include('partials.matric-card-styles')
<style>
    .matric-card-page {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 70px);
        padding: 30px 20px;
        background: #f4f6f9;
    }
</style>
@endpush

@section('content')
<div class="matric-card-page">
    <h2 class="mb-4">My Matric Card</h2>

    @include('partials.matric-flip-card', ['application' => $application])

    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-4">Return to Home</a>
</div>

@if (session('application_success'))
    <script>alert('Submission successful!');</script>
@endif
@endsection
