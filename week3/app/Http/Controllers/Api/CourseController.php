<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;

class CourseController extends Controller
{
    /**
     * Display all courses.
     */
    public function index()
    {
        return CourseResource::collection(
            Course::latest()->paginate(10)
        );
    }

    /**
     * Store a new course.
     */
    public function store(StoreCourseRequest $request)
    {
        $course = Course::create($request->validated());

        return (new CourseResource($course))
            ->additional([
                'message' => 'Course created successfully.'
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display a specific course.
     */
    public function show(Course $course)
    {
        return new CourseResource($course);
    }

    /**
     * Update a course.
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        $course->update($request->validated());

        return (new CourseResource($course->fresh()))
            ->additional([
                'message' => 'Course updated successfully.'
            ]);
    }

    /**
     * Delete a course.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully.'
        ], 200);
    }
}
