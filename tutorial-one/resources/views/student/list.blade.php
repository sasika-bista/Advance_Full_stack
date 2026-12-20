
<x-layouts.app title="Students">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Students</h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage, search and view all registered students.
        </p>
    </div>

    @if(session('success'))
        <p class="mb-4 rounded-md border border-green-300 bg-green-50 p-3 text-sm text-green-700">
            {{ session('success') }}
        </p>
    @endif

    <div class="mb-5">
        <a href="/students/create" class="text-white w-fit bg-[#94a0f9] flex items-center border-2 border-[#A78BFA] px-5 py-2 rounded-lg hover:bg-[#747ec9] hover:text-white cursor-pointer">
            Create Student
        </a>
    </div>

    <div class="mb-5">
        <label for="student-search" class="block mb-1 text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[700px] text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">ID</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Name</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Email</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Phone</th>
                    <th class="px-5 py-3 font-semibold whitespace-nowrap">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">

            </tbody>

        </table>

    </div>

    <div id="student-pagination" class="flex flex-wrap items-center justify-center gap-4 mt-5">

        <button
            type="button"
            id="student-previous"
            disabled
            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Next
        </button>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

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

                // Display the students
                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                // Update pagination information
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap">${student.id}</td>
                        <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-900">${student.name}</td>
                        <td class="px-5 py-4 whitespace-nowrap">${student.email}</td>
                        <td class="px-5 py-4 whitespace-nowrap">${student.phone ?? ''}</td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="/students/${student.id}"
                                class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                                    View
                                </a>

                                <a href="/students/${student.id}/edit"
                                class="text-[white] w-fit bg-[#C8B6FF] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 500);
        });
    </script>

</x-layouts.app>
