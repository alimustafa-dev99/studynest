<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Enrollment;
use App\Models\LessonCompletion;

class LessonController extends Controller
{

public function show(Lesson $lesson)
{
    $lesson->load('course');

    $user = auth()->user();

    $isInstructorOwner =
        $user->role === 'instructor' &&
        $lesson->course->instructor_id === $user->id;

    $isEnrolled = Enrollment::where('student_id', $user->id)
        ->where('course_id', $lesson->course_id)
        ->exists();

    abort_unless(
        $isInstructorOwner ||
        ($isEnrolled && $lesson->is_published),
        403
    );

    $lessons = $lesson->course->lessons()
        ->where('is_published', true)
        ->orderBy('order')
        ->get();

    $isCompleted = LessonCompletion::where('student_id', $user->id)
        ->where('lesson_id', $lesson->id)
        ->exists();

    $previousLesson = $lessons
        ->where('order', '<', $lesson->order)
        ->last();

    $nextLesson = $lessons
        ->firstWhere('order', '>', $lesson->order);

    return view('lessons.show', compact(
        'lesson',
        'lessons',
        'isCompleted',
        'previousLesson',
        'nextLesson',
        'isInstructorOwner'
    ));
}

public function complete(Lesson $lesson)
{
    $this->authorizeStudentLesson($lesson);

    LessonCompletion::firstOrCreate([
        'student_id' => auth()->id(),
        'lesson_id' => $lesson->id,
    ]);

    return back()->with('success', 'Lesson marked as complete!');
}

public function uncomplete(Lesson $lesson)
{
    $this->authorizeStudentLesson($lesson);

    LessonCompletion::where('student_id', auth()->id())
        ->where('lesson_id', $lesson->id)
        ->delete();

    return back()->with('success', 'Lesson marked as incomplete.');
}

private function authorizeStudentLesson(Lesson $lesson): void
{
    abort_unless(auth()->user()->role === 'student', 403);
    abort_unless($lesson->is_published, 404);

    $isEnrolled = Enrollment::where('student_id', auth()->id())
        ->where('course_id', $lesson->course_id)
        ->exists();

    abort_unless($isEnrolled, 403);
}
}
