<nav class="bg-gray-900 px-4 py-4 text-white sm:px-6 lg:px-8">
    <div class="mx-auto flex max-w-6xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-wide text-white">
            Training Institute
        </a>

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4">
        @guest
            <a href="{{ route('register') }}"
                class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">
                Register
            </a>
            <a href="{{ route('login') }}"
                class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">
                Login
            </a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}"
                class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : '' }}">
                Students
            </a>
            <a href="{{ route('courses.index') }}"
                class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : '' }}">
                Courses
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white md:w-auto">
                    Log Out
                </button>
            </form>
        @endauth
        </div>
    </div>
</nav>