<x-layouts.app title="{{ ucfirst($sickness) }} appointments">
    <h1>{{ ucfirst($sickness) }} psychologists</h1>
    <p>You have booked {{ $patient->appointments_count }} of your maximum 2 appointments.</p>
    <p><a href="{{ route('patient.profile.edit') }}">Change profile answers</a></p>

    @error('available_timeslot_id') <p class="error">{{ $message }}</p> @enderror

    <div class="grid">
        @forelse ($doctors as $doctor)
            <section class="card">
                <h2>{{ $doctor->user->name }}</h2>
                <p>{{ $doctor->bio }}</p>

                @foreach ($doctor->availableTimeslots as $timeslot)
                    <form method="POST" action="{{ route('appointments.store') }}">
                        @csrf
                        <input type="hidden" name="available_timeslot_id" value="{{ $timeslot->id }}">
                        <button type="submit" @disabled($patient->appointments_count >= 2)>
                            Book {{ $timeslot->starts_at->format('D d M H:i') }}
                        </button>
                    </form>
                @endforeach
            </section>
        @empty
            <p>No doctors are currently available for {{ $sickness }}.</p>
        @endforelse
    </div>
</x-layouts.app>
