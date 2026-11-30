<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>
    <div>
        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}"
                class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>
            <a href="{{ route('courses.index') }}"
                class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">Log Out</button>
            </form>
        @endauth
    </div>
</nav>