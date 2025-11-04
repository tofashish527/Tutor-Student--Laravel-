<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Enroll in a course (Student only)
    public function enroll(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('student_id', $request->user()->id)
            ->where('course_id', $courseId)
            ->first();

        if ($existingEnrollment) {
            return response()->json([
                'message' => 'You are already enrolled in this course',
            ], 400);
        }

        $enrollment = Enrollment::create([
            'student_id' => $request->user()->id,
            'course_id' => $courseId,
        ]);

        return response()->json([
            'message' => 'Successfully enrolled in the course',
            'enrollment' => $enrollment,
        ], 201);
    }

    // Get enrolled courses (Student only)
    public function enrolledCourses(Request $request)
    {
        $enrolledCourses = $request->user()
            ->enrolledCourses()
            ->with('teacher:id,name,email')
            ->withCount('students')
            ->get();

        return response()->json([
            'courses' => $enrolledCourses,
        ]);
    }

    // Get students enrolled in a course (Teacher only)
    public function courseStudents(Request $request, $id)
    {
        $course = Course::where('teacher_id', $request->user()->id)
            ->findOrFail($id);

        $students = $course->students()
            ->withPivot('enrolled_at')
            ->get();

        return response()->json([
            'course' => $course,
            'students' => $students,
        ]);
    }
}