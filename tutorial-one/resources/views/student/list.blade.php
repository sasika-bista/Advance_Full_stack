<x-layouts.app title="Students">

    <h1>Students</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="/students/create">Create Student</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">

        </tbody>

    </table>

    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
        >
            Next
        </button>

    </div>
    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
    </script>

</x-layouts.app>

