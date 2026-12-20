
<x-layouts.app title="create Students">

    <h1 class="text-2xl font-bold text-gray-800 mb-5">Create Student</h1>

    <form action="/students" method="POST" class="space-y-4">

        @csrf

        @if($errors->any())
            <div class="rounded-md border border-red-300 bg-red-50 p-4 text-red-600">
                <h3 class="font-semibold">Please fix the following errors:</h3>

                <ul class="list-disc pl-5 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label for="name" class="block mb-1 text-sm font-medium text-gray-700">
                Name
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div>
            <label for="email" class="block mb-1 text-sm font-medium text-gray-700">
                Email
            </label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div>
            <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">
                Phone
            </label>
            <input
                type="text"
                name="phone"
                id="phone"
                value="{{ old('phone') }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div>
            <label for="address" class="block mb-1 text-sm font-medium text-gray-700">
                Address
            </label>
            <textarea
                name="address"
                id="address"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >{{ old('address') }}</textarea>
        </div>

        <div>
            <label for="date_of_birth" class="block mb-1 text-sm font-medium text-gray-700">
                Date Of Birth
            </label>
            <input
                type="date"
                name="date_of_birth"
                id="date_of_birth"
                value="{{ old('date_of_birth') }}"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="flex flex-col md:flex-row gap-2 items-end mt-5">
            <button type="submit" class="text-white w-fit bg-[#94a0f9] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#747ec9] hover:text-white cursor-pointer">Create Student</button>

            <a href="/students" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">Back to students</a>

        </div>
    </form>

</x-layouts.app>
