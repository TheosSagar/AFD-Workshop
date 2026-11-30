<x-layouts.app title="Login">
    <h1>Login</h1>

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <x-form-input name="email" label="Email" type="email" required />
        <x-form-input name="password" label="Password" type="password" required />

        <button type="submit" class="btn">Login</button>
    </form>
</x-layouts.app>
