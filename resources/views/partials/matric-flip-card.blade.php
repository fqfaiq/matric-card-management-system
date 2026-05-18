<div class="flip-card {{ $application->cardStyleClass() }} {{ ($size ?? 'full') === 'profile' ? 'profile-card' : 'matric-card-full' }}"
     id="{{ $cardId ?? 'matric-card' }}">
    <div class="flip-card-inner">
        <div class="flip-card-front">
            <img src="{{ asset('images/logo-uis-2025.png') }}" class="logo" alt="UIS Logo">
            <img src="{{ $application->photoUrl() }}" class="student-photo" alt="Student photo">
            <h5>{{ $application->NAME }}</h5>
            <p><strong>Matric No:</strong> {{ $application->Matric }}</p>
        </div>
        <div class="flip-card-back">
            <p><strong>Faculty:</strong> {{ $application->Faculty }}</p>
            <p><strong>Programme:</strong> {{ $application->programmeLabel() }}</p>
            <p><strong>Session:</strong> {{ $application->Session }}</p>
            <p><strong>Phone:</strong> {{ $application->PhoneNo }}</p>
            <p><em>Valid Student Card</em></p>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        document.querySelectorAll('.flip-card[id]').forEach(function (card) {
            card.addEventListener('click', function () {
                this.querySelector('.flip-card-inner').classList.toggle('flipped');
            });
        });
    </script>
    @endpush
@endonce
