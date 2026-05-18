@extends('layouts.guest')

@section('title', 'Register')
@section('max-width', '450px')

@section('content')
    <h2>Register</h2>

    @if ($errors->any())
        <div class="alert alert-danger text-left">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name') }}" placeholder="AHMAD BIN ALI" required>
            <p class="hint mb-0">Full name as per IC</p>
        </div>

        <div class="form-group">
            <label for="matric">Matric Number</label>
            <input type="text" id="matric" name="matric" class="form-control"
                   value="{{ old('matric') }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email') }}"
                   placeholder="matricnumber@undergrad.uis.edu.my"
                   pattern="^(?:[0-9]{7}|[0-9]{2}[a-zA-Z]{2}[0-9]{4,5})@undergrad\.uis\.edu\.my$"
                   title="Use your student email to register"
                   required>
            <p class="hint mb-0">Use your student email to register</p>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div style="position: relative;">
                <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                <i class="bi bi-eye toggle-password" data-target="password"></i>
            </div>
            <p class="hint mb-0">Minimum 8 characters</p>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <div style="position: relative;">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                <i class="bi bi-eye toggle-password" data-target="password_confirmation"></i>
            </div>
        </div>

        <button type="submit" class="btn btn-success btn-block">Register</button>
    </form>

    <p class="mt-3 mb-0" style="font-size: 14px;">
        Already have an account? <a href="{{ route('login') }}">Login here</a>.
    </p>
@endsection
