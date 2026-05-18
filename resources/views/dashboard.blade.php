@extends('layouts.app')

@section('title', 'UIS Matric Card Management System')

@section('content')
    <div class="homepage-banner">
        <h2 class="banner-title">WELCOME TO UIS MATRIC CARD MANAGEMENT SYSTEM</h2>
        <img src="{{ asset('images/ikuti-media-sosial-uis.jpg') }}" alt="Follow UIS on social media">
    </div>

    @if (! session('welcome_shown'))
        <script>
            alert('Hello {{ addslashes(auth()->user()->name) }}, you have successfully logged in.');
        </script>
        @php session(['welcome_shown' => true]); @endphp
    @endif

    @if (request('msg') === 'success')
        <script>
            alert('Your replacement card application has been submitted successfully!');
            if (window.history.replaceState) {
                const url = new URL(window.location);
                url.searchParams.delete('msg');
                window.history.replaceState({}, document.title, url.pathname);
            }
        </script>
    @endif
@endsection
