<x-layouts.app title="create Students">

    <h1>Create Student</h1>

    <form action="/students" method="POST">

        @csrf

        @if($errors->any())
            <div>
                <h3>Please fix the following errors:</h3>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label for="name">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
            >
        </div>

        <br>

        <div>
            <label for="email">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
            >
        </div>

        <br>

        <div>
            <label for="phone">Phone</label>
            <input
                type="text"
                name="phone"
                id="phone"
                value="{{ old('phone') }}"
            >
        </div>

        <br>

        <div>
            <label for="address">Address</label>
            <textarea
                name="address"
                id="address"
            >{{ old('address') }}</textarea>
        </div>

        <br>

        <div>
            <label for="date_of_birth">Date Of Birth</label>
            <input
                type="date"
                name="date_of_birth"
                id="date_of_birth"
                value="{{ old('date_of_birth') }}"
            >
        </div>

        <br>


        <div class="flex flex-col md:flex-row gap-2 items-end mt-5">
            <button type="submit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">Create Student</button>

            <a href="/students" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">Back to students</a>

        </div>
    </form>

</x-layouts.app>