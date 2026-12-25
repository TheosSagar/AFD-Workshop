<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-2 text-sm text-gray-600">Search and manage the courses offered by the institute.</p>
        </div>

        <a href="{{ route('courses.create') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="mb-6">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-100 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th scope="col" class="px-4 py-3">ID</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Duration</th>
                        <th scope="col" class="px-4 py-3">Fee</th>
                        <th scope="col" class="px-4 py-3">Difficulty</th>
                        <th scope="col" class="px-4 py-3">Active</th>
                        <th scope="col" class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">
                                {{ ucfirst(strtolower($course->difficulty->value)) }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">
                                {{ $course->is_active ? 'Yes' : 'No' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                        class="rounded-md px-2 py-1 text-sm font-medium text-blue-600 hover:bg-blue-50">
                                        View
                                    </a>
                                    <a href="{{ route('courses.edit', $course) }}"
                                        class="rounded-md px-2 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">
                                        Edit
                                    </a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value == null ? '' : String(value);
            return element.innerHTML;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search.trim(),
            });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Unable to search courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                searchCourses(searchInput.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const difficulty = String(course.difficulty ?? '').toLowerCase();

            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(difficulty.charAt(0).toUpperCase() + difficulty.slice(1))}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-2">
                        <a href="/courses/${encodeURIComponent(course.id)}" class="rounded-md px-2 py-1 text-sm font-medium text-blue-600 hover:bg-blue-50">View</a>
                        <a href="/courses/${encodeURIComponent(course.id)}/edit" class="rounded-md px-2 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                        <form action="/courses/${encodeURIComponent(course.id)}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>