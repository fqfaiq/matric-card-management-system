@extends('layouts.app')

@section('title', 'Application Form')

@push('styles')
<style>
    body { background: #f0f0f0; }
    .form-container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .preview img {
        max-width: 150px;
        border-radius: 8px;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <h2>Application Form</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('application.preview') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" class="form-control" value="{{ $user->name }}" readonly>
        </div>

        <div class="form-group">
            <label>Matric Number</label>
            <input type="text" class="form-control" value="{{ $user->matric }}" readonly>
        </div>

        <div class="form-group">
            <label for="Faculty">Faculty</label>
            <select name="Faculty" id="Faculty" class="form-control" required>
                <option value="">-- Select Faculty --</option>
                @foreach (config('matric.faculties') as $faculty)
                    <option value="{{ $faculty }}" @selected(old('Faculty') === $faculty)>{{ $faculty }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="Programme">Programme</label>
            <select name="Programme" id="Programme" class="form-control" required>
                <option value="">-- Select Programme --</option>
                @foreach (config('matric.programmes') as $code => $label)
                    <option value="{{ $code }}" @selected(old('Programme') === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="PhoneNo">Phone Number</label>
            <input type="text" name="PhoneNo" id="PhoneNo" class="form-control"
                   value="{{ old('PhoneNo') }}" required>
        </div>

        <div class="form-group">
            <label for="Session">Session</label>
            <select name="Session" id="Session" class="form-control" required>
                <option value="">-- Select Session --</option>
                @foreach (config('matric.sessions') as $session)
                    <option value="{{ $session }}" @selected(old('Session') === $session)>{{ $session }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="Photo">Upload Photo</label>
            <input type="file" class="form-control-file" name="Photo" id="Photo"
                   accept="image/jpeg,image/png" required>
            <div class="preview" id="photoPreview"></div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Review Application</button>
    </form>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-block mt-2">Return to Home</a>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('Photo').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            alert('Max 2MB');
            e.target.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (ev) {
            document.getElementById('photoPreview').innerHTML = `<img src="${ev.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
