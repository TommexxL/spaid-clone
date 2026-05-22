<x-layouts.app title="Login">
    <h1>Log in</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <label>
            <input type="checkbox" name="remember" value="1" style="width:auto"> Remember me
        </label>

        <button type="submit">Send login code</button>
    </form>

    <p>Need an account? <a href="{{ route('register') }}">Register</a>.</p>
</x-layouts.app>
