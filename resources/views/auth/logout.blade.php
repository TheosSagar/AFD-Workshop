<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit"
        class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
        Log Out
    </button>
</form>
