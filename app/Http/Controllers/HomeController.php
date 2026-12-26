<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\LessonCompletion;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    
public function index(Request $request)
{
    $query = Course::where('is_published', true);

    // Get the selected search and filter values from the URL.
    $search = trim($request->query('search', ''));
    $category = $request->query('category', '');
    $level = $request->query('level', '');

    // Search the title OR description.
    if ($search !== '') {
        $search = mb_strtolower($search);

        $query->where(function ($searchQuery) use ($search) {
            $searchQuery->whereRaw(
                'LOWER(title) LIKE ?',
                ['%' . $search . '%']
            )->orWhereRaw(
                'LOWER(description) LIKE ?',
                ['%' . $search . '%']
            );
        });
    }

    // Apply the category filter if selected.
    if ($category !== '') {
        $query->where('category', $category);
    }

    // Apply the level filter if selected.
    if ($level !== '') {
        $query->where('level', $level);
    }

    $sort = $request->query('sort', 'newest');

    if ($sort === 'price_asc') {
        $query->orderBy('price', 'asc');

    } elseif ($sort === 'price_desc') {
        $query->orderBy('price', 'desc');

    } elseif ($sort === 'title_asc') {
        $query->orderBy('title', 'asc');

    } else {
        $sort = 'newest';
        $query->latest();
    }
$courses = $query
    ->with('instructor')
    ->paginate(9)
    ->withQueryString();

return view('home', compact('courses'));    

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
    $studentId = auth()->id();

    $enrollments = Enrollment::where('student_id', $studentId)
        ->with('course.instructor')
        ->latest()
        ->get();

    $totalCompletedLessons = 0;
    $totalProgress = 0;
    $coursesWithLessons = 0;

    foreach ($enrollments as $enrollment) {
        $course = $enrollment->course;

        if (!$course) {
            $enrollment->calculated_progress = 0;
            $enrollment->next_lesson = null;
            continue;
        }

        $publishedLessons = $course->lessons()
            ->where('is_published', true)
            ->orderBy('order')
            ->get();

        $totalLessons = $publishedLessons->count();

        $completedLessonIds = LessonCompletion::where(
            'student_id',
            $studentId
        )
            ->whereIn('lesson_id', $publishedLessons->pluck('id'))
            ->pluck('lesson_id');

        $completedCount = $completedLessonIds->count();

        $progress = $totalLessons > 0
            ? round(($completedCount / $totalLessons) * 100)
            : 0;

        $enrollment->calculated_progress = $progress;
        $enrollment->completed_lessons = $completedCount;
        $enrollment->total_lessons = $totalLessons;

        // First incomplete lesson; if all are complete, use the last lesson.
        $enrollment->next_lesson = $publishedLessons
            ->first(fn ($lesson) => !$completedLessonIds->contains($lesson->id));

        if (!$enrollment->next_lesson) {
            $enrollment->next_lesson = $publishedLessons->last();
        }

        $totalCompletedLessons += $completedCount;

        if ($totalLessons > 0) {
            $totalProgress += $progress;
            $coursesWithLessons++;
        }
    }

    $stats = [
        'enrolled' => $enrollments->count(),
        'completed' => $totalCompletedLessons,
        'average_progress' => $coursesWithLessons > 0
            ? round($totalProgress / $coursesWithLessons)
            : 0,
    ];

    return view('students.dashboard', compact('enrollments', 'stats'));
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
