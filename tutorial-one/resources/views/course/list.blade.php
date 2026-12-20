
<x-layouts.app title="Courses">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Courses</h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage, search and view all available courses.
        </p>
    </div>

    <div class="mb-5">
        <a href="{{ route('courses.create') }}" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-2 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">
            Create Course
        </a>
    </div>

    <div class="mb-5">
        <label for="course-search" class="block mb-1 text-sm font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by Course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[900px] text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">ID</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Name</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Duration</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Fee</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Active</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">

                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap">{{ $course->id }}</td>
                        <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $course->duration }} weeks</td>
                        <td class="px-5 py-4 whitespace-nowrap">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $course->difficulty }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">

                                <a href="{{ route('courses.show', $course) }}" class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}" class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('courses.destroy', $course)"
                                />

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let controller;

        async function searchCourses(search) {

            const params = new URLSearchParams({
                search: search
            });

            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            try {

                const response = await fetch(`/courses/search?${params}`, {
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-5 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Search failed:', error);
            }
        }

        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);
        });

        function buildTableRow(course) {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            return `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 whitespace-nowrap">${course.id}</td>
                    <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-900">${course.name}</td>
                    <td class="px-5 py-4 whitespace-nowrap">${course.duration} weeks</td>
                    <td class="px-5 py-4 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-5 py-4 whitespace-nowrap">${course.difficulty}</td>
                    <td class="px-5 py-4 whitespace-nowrap">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">

                            <a href="/courses/${course.id}"
                               class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                                View
                            </a>

                            <a href="/courses/${course.id}/edit"
                               class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                                Edit
                            </a>

                            <form action="/courses/${course.id}" method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">

                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
