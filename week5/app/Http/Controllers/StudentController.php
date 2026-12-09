<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private const PER_PAGE = 10;

    private function rules(?int $id = null): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($id)],
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string|max:500',
            'date_of_birth' => 'required|date|before:today',
        ];
    }

    // Only returns the page. Students are loaded with Fetch from data().
    public function index()
    {
        return view('students.index');
    }

    public function data(Request $request)
    {
        // 1. Get the search term
        $search = trim((string) $request->query('search', ''));

        // 2. Get the requested page (never below 1)
        $page = max(1, (int) $request->query('page', 1));

        // 3. Create the Student query
        $query = Student::query();

        // 4. Apply the search condition if a search term exists
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Work out the last page from the total number of matching records
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));

        // Never go past the last page
        $page = min($page, $lastPage);

        // 5. Apply pagination using skip() and take()
        $students = $query
            ->latest('id')
            ->skip(($page - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get()
            ->map(fn (Student $student) => [
                'id'            => $student->id,
                'name'          => $student->name,
                'email'         => $student->email,
                'phone'         => $student->phone,
                'date_of_birth' => $student->date_of_birth?->format('d M Y'),
            ]);

        // 6. Return the students and pagination information as JSON
        return response()->json([
            'students'     => $students,
            'current_page' => $page,
            'last_page'    => $lastPage,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student->id));
        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}