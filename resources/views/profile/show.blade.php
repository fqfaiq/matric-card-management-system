@extends('layouts.app')

@section('title', 'User Profile')

@push('styles')
@include('partials.matric-card-styles')
<style>
    .profile-page {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 30px 20px 50px;
        background: #fff;
        min-height: calc(100vh - 70px);
    }
    .profile-page h2 {
        font-weight: 600;
        margin-bottom: 30px;
        text-align: center;
    }
    .profile-layout {
        display: flex;
        gap: 50px;
        align-items: flex-start;
        justify-content: center;
        flex-wrap: wrap;
    }
    .profile-details table {
        width: 420px;
        max-width: 100%;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .profile-details table td {
        padding: 12px 16px;
        border-bottom: 1px solid #eee;
    }
    .profile-details table tr:last-child td {
        border-bottom: none;
    }
    .profile-details table td.label {
        font-weight: 600;
        width: 130px;
        background: #fafafa;
    }
</style>
@endpush

@section('content')
<div class="profile-page">
    <h2>User Profile</h2>

    <div class="profile-layout">
        @include('partials.matric-flip-card', [
            'application' => $application,
            'cardId' => 'profile-matric-card',
            'size' => 'profile',
        ])

        <div class="profile-details">
            <table>
                <tr>
                    <td class="label">Name</td>
                    <td>{{ $application->NAME }}</td>
                </tr>
                <tr>
                    <td class="label">Matric</td>
                    <td>{{ $application->Matric }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <td class="label">Faculty</td>
                    <td>{{ $application->Faculty }}</td>
                </tr>
                <tr>
                    <td class="label">Programme</td>
                    <td>{{ $application->programmeLabel() }}</td>
                </tr>
                <tr>
                    <td class="label">Phone</td>
                    <td>{{ $application->PhoneNo }}</td>
                </tr>
                <tr>
                    <td class="label">Session</td>
                    <td>{{ $application->Session }}</td>
                </tr>
            </table>
        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-4">Return to Home</a>
</div>
@endsection
