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

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `/students/data?${params}`;

            // Cancel the previous request if one exists
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const response = await fetch(url, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch students');
                }

                const data = await response.json();

                // We'll render the students here next

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            }
        }
    </script>

</x-layouts.app>

