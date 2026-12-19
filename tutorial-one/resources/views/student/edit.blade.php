<x-layouts.app title="Edit Students">

    <h1>Edit Student</h1>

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

    <form action="/students/{{$student->id}}" method="POST">

     @csrf
     @method('PUT')
        <div>
            <label for="name">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $student->name) }}"
            >
        </div>
        <br>
        <div>
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $student->email) }}"
            >
        </div>
        <br>
        <div>
            <label for="phone">Phone</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $student->phone) }}"
            >
        </div>
        <br>
        <div>
            <label for="address">Address</label>
            <textarea
                id="address"
                name="address"
            >{{ old('address', $student->address) }}</textarea>
        </div>
        <br>
        <div>
            <label for="date_of_birth">Date of Birth</label>
            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old('date_of_birth', $student->date_of_birth) }}"
            >
        </div>
        <br>
        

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