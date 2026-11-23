<?php

use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\CourseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Default Laravel user route
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Student API routes
Route::apiResource('students', StudentController::class);

// Course API routes
Route::apiResource('courses', CourseController::class);
