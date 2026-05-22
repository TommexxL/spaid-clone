<x-layouts.app title="Patient profile">
    <h1>Tell us what you need help with</h1>
    <p>Select one sickness and your current care context. We will show matching psychologists next.</p>

    <form method="POST" action="{{ route('patient.profile.update') }}">
        @csrf
        <label for="sickness">Sickness</label>
        <select id="sickness" name="sickness" required>
            @foreach ($sicknesses as $sickness)
                <option value="{{ $sickness }}" @selected(old('sickness', $patient?->sickness) === $sickness)>
                    {{ ucfirst($sickness) }}
                </option>
            @endforeach
        </select>
        @error('sickness') <p class="error">{{ $message }}</p> @enderror

        <label for="medicated">Are you medicated?</label>
        <select id="medicated" name="medicated" required>
            <option value="1" @selected(old('medicated', $patient?->medicated) == 1)>Yes</option>
            <option value="0" @selected(old('medicated', $patient?->medicated) == 0)>No</option>
        </select>

        <label for="in_treatment">Are you already in treatment?</label>
        <select id="in_treatment" name="in_treatment" required>
            <option value="1" @selected(old('in_treatment', $patient?->in_treatment) == 1)>Yes</option>
            <option value="0" @selected(old('in_treatment', $patient?->in_treatment) == 0)>No</option>
        </select>

        <button type="submit">Find matching doctors</button>
    </form>
</x-layouts.app>
