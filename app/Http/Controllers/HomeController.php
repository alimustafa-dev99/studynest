<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;


class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_published', true)
            ->with('instructor')
            ->latest()
            ->get();

        return view('home', compact('courses'));
    }

    public function showCourse(string $slug)
{
    $course = Course::with('instructor')
        ->where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    // Only published lessons can appear on the public page.
    $lessons = $course->lessons()
        ->where('is_published', true)
        ->orderBy('order')
        ->get();

    // Check whether the logged-in student is enrolled.
    $isEnrolled = auth()->check()
        && auth()->user()->role === 'student'
        && Enrollment::where('student_id', auth()->id())
            ->where('course_id', $course->id)
            ->exists();

    return view('courses.show', compact(
        'course',
        'lessons',
        'isEnrolled'
    ));
}

    public function studentPage()
    {
        $enrollments = Enrollment::where('student_id', auth()->id())
            ->with('course.instructor')
            ->latest()
            ->get();

        return view('students.dashboard', compact('enrollments'));
    }

    public function instructorPage()
    {
        $courses = Course::where('instructor_id', auth()->id())
            ->withCount('lessons')
            ->latest()
            ->get();

        $stats = [
            'total' => $courses->count(),
            'published' => $courses->where('is_published', true)->count(),
            'drafts' => $courses->where('is_published', false)->count(),
        ];

        return view('instructors.dashboard', compact('courses', 'stats'));
    }

    public function adminPage()
    {
        $stats = [
            'users' => User::count(),
            'students' => User::where('role', 'student')->count(),
            'instructors' => User::where('role', 'instructor')->count(),
            'courses' => Course::count(),
            'published' => Course::where('is_published', true)->count(),
        ];

        $recentCourses = Course::with('instructor')
            ->latest()
            ->take(5)
            ->get();

        return view(
            'admins.dashboard',
            compact('stats', 'recentCourses')
        );
    }
}
