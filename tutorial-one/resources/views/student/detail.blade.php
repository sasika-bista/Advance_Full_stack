<x-layouts.app title="Students Details">
    <h1>Student Details</h1>

    <p>
        <strong>ID:</strong>
        {{$student -> id}}
    </p>
    
    <p>
        <strong>Name:</strong>
        {{$student -> name}}
    </p>
    
    <p>
        <strong>Email:</strong>
        {{$student -> email}}
    </p>
    
    <p>
        <strong>Phone:</strong>
        {{$student -> phone}}
    </p>
    
    <p>
        <strong>Address:</strong>
        {{$student -> address}}
    </p>
    
    <p>
        <strong>Date of Birth:</strong>
        {{$student -> date_of_birth}}
    </p>

    <div class="flex flex-col md:flex-row gap-2 items-end mt-5">
            <a href="/students/{{$student->id}}/edit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">Edit Student</a>

        <a href="/students" class="text-[#7146f1] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">Back to Students</a>

    </div>
</x-layouts.app>