@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
    <h2>Reset Password</h2>
    <p class="subtitle">Enter your email and new password.</p>

    @if ($errors->any())
        <div class="alert alert-danger text-left">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" class="form-control" minlength="8" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
    </form>

    <p class="mt-3 mb-0" style="font-size: 14px;">
        <a href="{{ route('login') }}">Back to login</a>
    </p>
@endsection
