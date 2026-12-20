
<x-layouts.app title="Students Details">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">
            View detailed information about this student.
        </p>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">ID</p>
                <p class="text-base font-semibold text-gray-900">
                    {{ $student->id }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Name</p>
                <p class="text-base font-semibold text-gray-900">
                    {{ $student->name }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Email</p>
                <p class="text-base font-semibold text-gray-900">
                    {{ $student->email }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Phone</p>
                <p class="text-base font-semibold text-gray-900">
                    {{ $student->phone }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Address</p>
                <p class="text-base font-semibold text-gray-900">
                    {{ $student->address }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Date of Birth</p>
                <p class="text-base font-semibold text-gray-900">
                    {{ $student->date_of_birth }}
                </p>
            </div>

        </div>

    </div>

    <div class="flex flex-col md:flex-row gap-2 items-end mt-5">
        <a href="/students/{{$student->id}}/edit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">Edit Student</a>

        <a href="/students" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">Back to Students</a>
    </div>

</x-layouts.app>
