<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Course;

class EnrollmentController extends Controller
{
     public function store(Course $course)
    {
        // Only published courses can be enrolled in
        abort_unless($course->is_published, 404);

        // Create the enrollment if it doesn't already exist
        Enrollment::firstOrCreate([
            'student_id' => auth()->id(),
            'course_id' => $course->id,
        ]);

        return redirect()
            ->route('courses.show', $course->slug)
            ->with('success', 'You are now enrolled in this course!');
    }
}
