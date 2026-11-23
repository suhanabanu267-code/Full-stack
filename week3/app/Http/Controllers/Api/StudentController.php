<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Resources\StudentResource;

class StudentController extends Controller
{
    /**
     * Display all students.
     */
    public function index()
    {
        return StudentResource::collection(
            Student::latest()->paginate(10)
        );
    }

    /**
     * Store a new student.
     */
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return (new StudentResource($student))
            ->additional([
                'message' => 'Student created successfully.'
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display a specific student.
     */
    public function show(Student $student)
    {
        return new StudentResource($student);
    }

    /**
     * Update a student.
     */
    public function update(
        UpdateStudentRequest $request,
        Student $student
    ) {
        $student->update($request->validated());

        return (new StudentResource($student->fresh()))
            ->additional([
                'message' => 'Student updated successfully.'
            ]);
    }

    /**
     * Delete a student.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully.'
        ], 200);
    }
}
