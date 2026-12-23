<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST"
            class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf

            <div class="grid gap-5">
                <x-students.form :student="new \App\Models\Student()" />
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit"
                    class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Create Student
                </button>
                <a href="{{ route('students.index') }}"
                    class="rounded-md px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-100">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>