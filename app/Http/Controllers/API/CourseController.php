<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Get all courses (for All Courses page)
    public function index()
    {
        $courses = Course::with('teacher:id,name,email')
            ->withCount('students')
            ->latest()
            ->get();

        return response()->json([
            'courses' => $courses,
        ]);
    }

    // Get single course details
    public function show($id)
    {
        $course = Course::with('teacher:id,name,email')
            ->withCount('students')
            ->findOrFail($id);

        return response()->json([
            'course' => $course,
        ]);
    }

    // Get teacher's own courses (My Courses page)
    public function myCourses(Request $request)
    {
        $courses = Course::where('teacher_id', $request->user()->id)
            ->withCount('students')
            ->latest()
            ->get();

        return response()->json([
            'courses' => $courses,
        ]);
    }

    // Create new course (Teacher only)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        $course = Course::create([
            'teacher_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'thumbnail' => $request->thumbnail,
            'status' => $request->status ?? 'active',
        ]);

        return response()->json([
            'message' => 'Course created successfully',
            'course' => $course,
        ], 201);
    }

    // Update course (Teacher only)
    public function update(Request $request, $id)
    {
        $course = Course::where('teacher_id', $request->user()->id)
            ->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        $course->update($request->only(['title', 'description', 'thumbnail', 'status']));

        return response()->json([
            'message' => 'Course updated successfully',
            'course' => $course,
        ]);
    }

    // Delete course (Teacher only)
    public function destroy(Request $request, $id)
    {
        $course = Course::where('teacher_id', $request->user()->id)
            ->findOrFail($id);

        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully',
        ]);
    }
}