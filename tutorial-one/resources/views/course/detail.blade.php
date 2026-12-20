<x-layouts.app title="Course Details">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Course Details</h1>
        <p class="mt-1 text-sm text-gray-500">
            View detailed information about this course.
        </p>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="mb-1 text-sm font-medium text-gray-500">ID</p>
                <p class="text-base font-semibold text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="mb-1 text-sm font-medium text-gray-500">Name</p>
                <p class="text-base font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="mb-1 text-sm font-medium text-gray-500">Description</p>
                <p class="text-base font-semibold text-gray-900">{{ $course->description }}</p>
            </div>

            <div>
                <p class="mb-1 text-sm font-medium text-gray-500">Duration</p>
                <p class="text-base font-semibold text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="mb-1 text-sm font-medium text-gray-500">Fee</p>
                <p class="text-base font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="mb-1 text-sm font-medium text-gray-500">Difficulty</p>
                <p class="text-base font-semibold text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="mb-1 text-sm font-medium text-gray-500">Active</p>
                <p class="text-base font-semibold text-gray-900">
                    {{ $course->is_active ? 'Yes' : 'No' }}
                </p>
            </div>

        </div>
    </div>

    <div class="flex flex-col gap-2 items-end mt-10">
        <a href="{{ route('courses.edit', $course) }}" class="text-white w-fit bg-[#94a0f9] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#747ec9] hover:text-white cursor-pointer">
            Edit Course
        </a>

        <a href="{{ route('courses.index') }}" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
            Back to Courses
        </a>
    </div>

</x-layouts.app>