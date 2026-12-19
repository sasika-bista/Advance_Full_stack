<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">
        Create Course
    </a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by Course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class=" flex flex-col gap-2 md:flex-row">
                        <a href="{{ route('courses.show', $course) }}" class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">Edit</a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                        <td colspan="7">No courses found.</td>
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
            <tr>
                <td>${course.id}</td>
                <td>${course.name}</td>
                <td>${course.duration} weeks</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${course.difficulty}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>
                <td>
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form action="/courses/${course.id}" method="POST"
                        class="inline-form"
                        onsubmit="return confirm('Are you sure you want to delete this record?')">

                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>

</x-layouts.app>