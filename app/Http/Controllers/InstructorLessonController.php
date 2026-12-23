<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstructorLessonController extends Controller
{
    private function checkOwnership(Course $course): void
    {
        abort_unless(
            (int) $course->instructor_id === (int) auth()->id(),
            403,
            'You cannot manage lessons for another instructor’s course.'
        );
    }

    private function checkLesson(Course $course, Lesson $lesson): void
    {
        abort_unless(
            (int) $lesson->course_id === (int) $course->id,
            404,
            'Lesson not found in this course.'
        );
    }

    public function index(Course $course)
    {
        $this->checkOwnership($course);

        $lessons = $course->lessons()
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        return view('instructors.courses.lessons', compact(
            'course',
            'lessons'
        ));
    }

    public function store(Request $request, Course $course)
    {
        $this->checkOwnership($course);

        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $data['order'] = ((int) $course->lessons()->max('order')) + 1;
        $data['is_published'] = false;

        $course->lessons()->create($data);

        return redirect()
            ->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Lesson created as a draft.');
    }

    public function update(
        Request $request,
        Course $course,
        Lesson $lesson
    ) {
        $this->checkOwnership($course);
        $this->checkLesson($course, $lesson);

        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'is_published' => ['required', 'boolean'],
        ]);

        $lesson->update($data);

        return redirect()
            ->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Lesson updated successfully.');
    }

    public function move(
        Request $request,
        Course $course,
        Lesson $lesson
    ) {
        $this->checkOwnership($course);
        $this->checkLesson($course, $lesson);

        $data = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        DB::transaction(function () use ($course, $lesson, $data) {
            $lessons = $course->lessons()
                ->orderBy('order')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $currentIndex = $lessons->search(
                fn ($item) => (int) $item->id === (int) $lesson->id
            );

            if ($currentIndex === false) {
                abort(404, 'Lesson not found.');
            }

            $otherIndex = $data['direction'] === 'up'
                ? $currentIndex - 1
                : $currentIndex + 1;

            // Nothing to do when already at the relevant boundary.
            if ($otherIndex < 0 || $otherIndex >= $lessons->count()) {
                return;
            }

            $items = $lessons->all();

            [$items[$currentIndex], $items[$otherIndex]] = [
                $items[$otherIndex],
                $items[$currentIndex],
            ];

            // Normalize order to 1, 2, 3, ... after swapping.
            foreach ($items as $index => $item) {
                $item->order = $index + 1;
                $item->save();
            }
        });

        return redirect()
            ->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Lesson order updated.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $this->checkOwnership($course);
        $this->checkLesson($course, $lesson);

        $lesson->delete();

        // Keep remaining lessons in a continuous order.
        $remaining = $course->lessons()
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        foreach ($remaining as $index => $item) {
            $item->order = $index + 1;
            $item->save();
        }

        return redirect()
            ->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Lesson deleted successfully.');
    }
}
