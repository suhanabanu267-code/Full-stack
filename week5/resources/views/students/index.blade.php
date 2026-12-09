<x-layouts.app title="Students">

    <style>
        #student-search {
            width: 100%;
            max-width: 400px;
            padding: 6px;
        }

        #student-pagination {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }

        #student-pagination button {
            background: #2563eb;
            color: #ffffff;
            border: 0;
            border-radius: 4px;
            padding: 8px 14px;
            font-size: 14px;
            cursor: pointer;
        }

        #student-pagination button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }
    </style>

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group" style="margin-top: 16px;">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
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
        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;

        const studentTableBody = document.querySelector('#student-table-body');

        // Stops student data from being treated as HTML
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        // Convert the student data to table rows
        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="6">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${escapeHtml(student.date_of_birth)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update the Previous / Next buttons and the page label
        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load students using Fetch
        async function loadStudents(page = 1) {
            // 3.13 Abort the previous request
            if (studentController) {
                studentController.abort();
            }

            // 3.13 Create a new AbortController for this request
            studentController = new AbortController();

            try {
                // Get the current search value
                const search = document.querySelector('#student-search').value.trim();

                // Build the URL containing search and page
                const params = new URLSearchParams({ page: page });
                if (search !== '') {
                    params.set('search', search);
                }

                // Send the Fetch request, with the signal so it can be cancelled
                const response = await fetch(`{{ route('students.data') }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });

                // Check whether the response was successful
                if (!response.ok) {
                    throw new Error(`Server error (${response.status}). Please try again.`);
                }

                // Convert the response to JSON
                const data = await response.json();

                // Render the students
                studentTableBody.innerHTML = renderStudents(data);

                // Update the pagination state variables
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update the pagination controls
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                // A cancelled request is expected, not an error
                if (error.name === 'AbortError') {
                    return;
                }

                // A genuine failure. A network problem shows up as a TypeError
                const message = error instanceof TypeError
                    ? 'Network error. Please check your connection and try again.'
                    : error.message;

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="6" style="color: #c5221f;">${escapeHtml(message)}</td>
                    </tr>
                `;
            }
        }

        // 3.9 Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // 3.10 Next button
        document
            .querySelector('#student-next')
            .addEventListener('click', function () {
                // Make sure the current page is not already the last page
                if (currentStudentPage >= lastStudentPage) {
                    return;
                }

                // Load the next page
                loadStudents(currentStudentPage + 1);
            });

        // 3.11 Previous button
        document
            .querySelector('#student-previous')
            .addEventListener('click', function () {
                // Make sure the current page is not page 1
                if (currentStudentPage <= 1) {
                    return;
                }

                // Load the previous page
                loadStudents(currentStudentPage - 1);
            });

        // 3.12 Debounced search
        let studentSearchTimeout;

        document
            .querySelector('#student-search')
            .addEventListener('input', function () {
                // Cancel the previous timeout
                clearTimeout(studentSearchTimeout);

                // Start a new timeout
                studentSearchTimeout = setTimeout(function () {
                    // Searching always starts from page 1
                    loadStudents(1);
                }, 400);
            });
    </script>

</x-layouts.app>