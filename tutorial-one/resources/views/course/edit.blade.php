
<x-layouts.app title="Edit Course">

    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        @include('course._form')


        <div class="flex flex-col md:flex-row gap-2 items-end mt-5">
            <button type="submit" class="text-white w-fit bg-[#94a0f9] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#747ec9] hover:text-white cursor-pointer">
                Update Course
            </button>

            <a href="{{ route('courses.show', $course) }}" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                Cancel
            </a>
        </div>
    </form>

</x-layouts.app>
