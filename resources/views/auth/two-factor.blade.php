<x-layouts.app title="Two factor authentication">
    <h1>Enter your login code</h1>
    <p>Check your email for the six-digit code.</p>

    <form method="POST" action="{{ route('two-factor.store') }}">
        @csrf
        <label for="code">Code</label>
        <input id="code" name="code" inputmode="numeric" required autofocus>
        @error('code') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Verify code</button>
    </form>

    <form method="POST" action="{{ route('two-factor.resend') }}">
        @csrf
        <button type="submit">Send a new code</button>
    </form>
</x-layouts.app>
