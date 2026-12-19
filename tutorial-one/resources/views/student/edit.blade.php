
<x-layouts.app title="Edit Students">

    <h1 class="text-2xl font-bold text-gray-800 mb-5">Edit Student</h1>

    @if($errors->any())
        <div class="rounded-md border border-red-300 bg-red-50 p-4 text-red-600 mb-4">
            <h3 class="font-semibold">Please fix the following errors:</h3>

            <ul class="list-disc pl-5 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/students/{{$student->id}}" method="POST" class="space-y-4">

        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block mb-1 text-sm font-medium text-gray-700">
                Name
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $student->name) }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div>
            <label for="email" class="block mb-1 text-sm font-medium text-gray-700">
                Email
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $student->email) }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div>
            <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">
                Phone
            </label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $student->phone) }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div>
            <label for="address" class="block mb-1 text-sm font-medium text-gray-700">
                Address
            </label>
            <textarea
                id="address"
                name="address"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >{{ old('address', $student->address) }}</textarea>
        </div>

        <div>
            <label for="date_of_birth" class="block mb-1 text-sm font-medium text-gray-700">
                Date of Birth
            </label>
            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old('date_of_birth', $student->date_of_birth) }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="flex flex-col md:flex-row gap-2 items-end mt-5">
            <button type="submit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">
                Update Student
            </button>
            
            <a href="/students" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                Back to Students
            </a>
        </div>

    </form>

</x-layouts.app>
