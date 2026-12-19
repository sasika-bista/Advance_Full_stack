
<x-layouts.app title="Create Course">

    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST" >
        @csrf

        @include('course._form')


        <div class="flex flex-col md:flex-row gap-2 items-end mt-5">
            <button type="submit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">
                Create Course
            </button>

            <a href="{{ route('courses.index') }}" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                Cancel
            </a>
        </div>
    </form>

</x-layouts.app>
