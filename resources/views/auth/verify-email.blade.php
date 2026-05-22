<x-layouts.app title="Verify email">
    <h1>Verify your email</h1>
    <p>We sent a verification link to your email address. Click it before choosing your patient profile.</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Resend verification email</button>
    </form>
</x-layouts.app>
