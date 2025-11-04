<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CourseController;
use App\Http\Controllers\API\EnrollmentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // All Courses (both teacher & student can see)
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    
    // Teacher only routes
    Route::middleware('role:teacher')->group(function () {
        Route::post('/courses', [CourseController::class, 'store']);
        Route::put('/courses/{id}', [CourseController::class, 'update']);
        Route::delete('/courses/{id}', [CourseController::class, 'destroy']);
        Route::get('/my-courses', [CourseController::class, 'myCourses']);
        Route::get('/courses/{id}/students', [EnrollmentController::class, 'courseStudents']);
    });
    
    // Student only routes
    Route::middleware('role:student')->group(function () {
        Route::post('/enroll/{courseId}', [EnrollmentController::class, 'enroll']);
        Route::get('/enrolled-courses', [EnrollmentController::class, 'enrolledCourses']);
    });
});