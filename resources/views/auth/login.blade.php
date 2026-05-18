@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>
    <p class="subtitle">Sign in with your UIS account</p>

    @if ($errors->any())
        <div class="alert alert-danger text-left">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email') }}"
                   pattern="^[a-zA-Z0-9._%+-]+@undergrad\.uis\.edu\.my$"
                   title="Only student emails are allowed"
                   required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div style="position: relative;">
                <input type="password" id="password" name="password" class="form-control" required>
                <i class="bi bi-eye toggle-password" data-target="password"></i>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>

    <div class="mt-3" style="font-size: 14px;">
        <p>Don't have an account? <a href="{{ route('register') }}">Register here</a>.</p>
        <p><a href="{{ route('password.reset') }}">Forgot password?</a></p>
    </div>
@endsection
