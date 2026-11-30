<x-layouts.app title="Register">
    <h1>Register</h1>

    <form method="POST" action="{{ url('/register') }}">
        @csrf

        <x-form-input name="name" label="Name" required />
        <x-form-input name="email" label="Email" type="email" required />
        <x-form-input name="password" label="Password" type="password" required />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

        <button type="submit" class="btn">Register</button>
    </form>
</x-layouts.app>
