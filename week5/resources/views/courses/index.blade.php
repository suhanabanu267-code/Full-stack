@extends('layouts.app')
@section('title', 'Courses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>

    <div class="mb-3">
        <label for="course-search" class="form-label">Search Courses</label>
        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search by course name..."
        >
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} wks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>
                        <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this course?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">No courses found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div id="course-pagination">
        {{ $courses->links() }}
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const coursePagination = document.querySelector('#course-pagination');

        // Remember the original server-rendered table so clearing the search restores it
        const originalRows = courseResults.innerHTML;

        // Holds the controller of the request that is currently running
        let courseController = null;

        async function searchCourses(search) {
            // Abort the previous request before doing anything else
            if (courseController) {
                courseController.abort();
                courseController = null;
            }

            // Empty search: restore the original paginated list
            if (search.trim() === '') {
                courseResults.innerHTML = originalRows;
                coursePagination.style.display = '';
                return;
            }

            // Create a new AbortController for this request
            courseController = new AbortController();
            const currentController = courseController;

            try {
                // Build the query string
                const params = new URLSearchParams({ search: search });

                // Send the fetch request; the signal lets us cancel it
                const response = await fetch(`{{ route('courses.search') }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: currentController.signal
                });

                // Handle server error responses (401, 403, 419, 500, ...)
                if (!response.ok) {
                    throw new Error(`Server error (${response.status}). Please try again.`);
                }

                const courses = await response.json();

                // Update the table with the returned data
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr><td colspan="7" class="text-center text-muted">No courses found.</td></tr>
                    `;
                } else {
                    courseResults.innerHTML = courses.map(buildTableRow).join('');
                }

                // Search results are not paginated, so hide the page links
                coursePagination.style.display = 'none';
            } catch (error) {
                // A cancelled request is expected, not an error
                if (error.name === 'AbortError') {
                    return;
                }

                // A genuine failure (network down, server error, bad JSON)
                const message = error instanceof TypeError
                    ? 'Network error. Please check your connection and try again.'
                    : error.message;

                courseResults.innerHTML = `
                    <tr><td colspan="7" class="text-center text-danger">${escapeHtml(message)}</td></tr>
                `;
                coursePagination.style.display = 'none';
            }
        }

        // Debounce: wait until the user stops typing before searching
        let searchTimeout;

        searchInput.addEventListener('input', function () {
            // Clear the previous timeout
            clearTimeout(searchTimeout);

            // Start a new timeout and store it so the next keystroke can clear it
            const value = this.value;
            searchTimeout = setTimeout(function () {
                searchCourses(value);
            }, 400);
        });

        // Stops course names from being treated as HTML
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            const statusClass = course.is_active ? 'bg-success' : 'bg-secondary';
            const statusText = course.is_active ? 'Active' : 'Inactive';

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} wks</td>
                    <td>${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td><span class="badge ${statusClass}">${statusText}</span></td>
                    <td class="text-end">
                        <a href="/courses/${course.id}" class="btn btn-sm btn-info">View</a>
                        <a href="/courses/${course.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this course?');">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection