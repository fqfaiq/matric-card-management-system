@extends('layouts.app')

@section('title', 'Preview Application')

@push('styles')
<style>
    body { background: #f4f6f9; }
    .preview-container {
        max-width: 700px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .photo {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: 4px solid #fff;
        margin: 20px auto;
        object-fit: cover;
    }
    table {
        width: 100%;
        max-width: 500px;
        margin: 20px auto;
        border-collapse: collapse;
        text-align: left;
    }
    table td {
        padding: 10px 12px;
        border-bottom: 1px solid #eee;
    }
    table td.label {
        font-weight: 600;
        background: #f9f9f9;
        width: 130px;
    }
</style>
@endpush

@section('content')
<div class="preview-container">
    <h2>Review Your Application</h2>
    <p>Please review your details before confirming submission.</p>

    <img src="{{ \App\Support\StudentPhotoStorage::url($photoFilename) }}" alt="Student photo" class="photo">

    <table>
        <tr><td class="label">Name</td><td>{{ $user->name }}</td></tr>
        <tr><td class="label">Matric</td><td>{{ $user->matric }}</td></tr>
        <tr><td class="label">Faculty</td><td>{{ $faculty }}</td></tr>
        <tr><td class="label">Programme</td><td>{{ config('matric.programmes.'.$programme, $programme) }}</td></tr>
        <tr><td class="label">Phone</td><td>{{ $phone }}</td></tr>
        <tr><td class="label">Session</td><td>{{ $session }}</td></tr>
    </table>

    <form method="POST" action="{{ route('application.store') }}" class="d-inline">
        @csrf
        <input type="hidden" name="NAME" value="{{ $user->name }}">
        <input type="hidden" name="Matric" value="{{ $user->matric }}">
        <input type="hidden" name="Faculty" value="{{ $faculty }}">
        <input type="hidden" name="Programme" value="{{ $programme }}">
        <input type="hidden" name="PhoneNo" value="{{ $phone }}">
        <input type="hidden" name="Session" value="{{ $session }}">
        <input type="hidden" name="Photo" value="{{ $photoFilename }}">
        <button type="submit" class="btn btn-success">Confirm &amp; Submit</button>
    </form>

    <a href="{{ route('application.create') }}" class="btn btn-secondary ml-2">Go Back &amp; Edit</a>
</div>
@endsection
