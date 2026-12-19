
<x-layouts.app title="Create Course">

    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        @include('course._form')

        <button type="submit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">
            Create Course
        </button>

        <a href="{{ route('courses.index') }}">
            Cancel
        </a>
    </form>

</x-layouts.app>
