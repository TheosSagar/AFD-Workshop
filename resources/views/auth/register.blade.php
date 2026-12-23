<x-layouts.app title="Register">
    <div class="mx-auto flex w-full max-w-md flex-1 items-center">
        <div class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>

            <form method="POST" action="{{ url('/register') }}" class="grid gap-5">
                @csrf

                <x-form-input name="name" label="Name" required />
                <x-form-input name="email" label="Email" type="email" required />
                <x-form-input name="password" label="Password" type="password" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

                <button type="submit"
                    class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">
                    Login
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>
