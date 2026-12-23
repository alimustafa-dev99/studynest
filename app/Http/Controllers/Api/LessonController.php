<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LessonController extends Controller
{
    public function index(Course $course): JsonResponse
    {
        // abort_unless($course->is_published, 404);

        return response()->json([
            'data' => $course->lessons()
                ->where('is_published', true)
                ->get(['id', 'course_id', 'title', 'order']),
        ]);
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $this->authorizeCourse($request, $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'content' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'order' => [
                'required',
                'integer',
                'min:1',
                'unique:lessons,order,NULL,id,course_id,' . $course->id,
            ],
        ]);

        $lesson = $course->lessons()->create($data);

        return response()->json([
            'message' => 'Lesson created.',
            'data' => $lesson,
        ], 201);
    }

    public function update(
        Request $request,
        Course $course,
        Lesson $lesson
    ): JsonResponse {
        $this->authorizeCourse($request, $course);
        $this->ensureLessonBelongsToCourse($course, $lesson);

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:3', 'max:255'],
            'content' => ['sometimes', 'nullable', 'string'],
            'video_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'order' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
                'unique:lessons,order,' . $lesson->id . ',id,course_id,' . $course->id,
            ],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $lesson->update($data);

        return response()->json([
            'message' => 'Lesson updated.',
            'data' => $lesson->fresh(),
        ]);
    }

    public function destroy(
        Request $request,
        Course $course,
        Lesson $lesson
    ): JsonResponse {
        $this->authorizeCourse($request, $course);
        $this->ensureLessonBelongsToCourse($course, $lesson);

        $lesson->delete();

        return response()->json([
            'message' => 'Lesson deleted.',
        ]);
    }

    public function reorder(Request $request, Course $course): JsonResponse
    {
        $this->authorizeCourse($request, $course);

        $data = $request->validate([
            'lesson_ids' => ['required', 'array', 'min:1'],
            'lesson_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $lessons = $course->lessons()
            ->whereIn('id', $data['lesson_ids'])
            ->get();

        if (
            $lessons->count() !== count($data['lesson_ids']) ||
            $lessons->count() !== $course->lessons()->count()
        ) {
            throw ValidationException::withMessages([
                'lesson_ids' => [
                    'Provide every lesson ID for this course exactly once.',
                ],
            ]);
        }

        DB::transaction(function () use ($course, $data) {
            $offset = $course->lessons()->max('order')
                + count($data['lesson_ids']) + 1;

            foreach ($data['lesson_ids'] as $id) {
                $course->lessons()
                    ->whereKey($id)
                    ->increment('order', $offset);
            }

            foreach ($data['lesson_ids'] as $index => $id) {
                $course->lessons()
                    ->whereKey($id)
                    ->update(['order' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Lessons reordered.',
            'data' => $course->lessons()->get(['id', 'title', 'order']),
        ]);
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        $user = $request->user();

        abort_unless(
            $user && (
                $user->role === 'admin' ||
                (
                    $user->role === 'instructor' &&
                    $course->instructor_id === $user->id
                )
            ),
            403,
            'You cannot manage lessons for this course.'
        );
    }

    private function ensureLessonBelongsToCourse(
        Course $course,
        Lesson $lesson
    ): void {
        abort_unless(
            $lesson->course_id === $course->id,
            404,
            'Lesson not found in this course.'
        );
    }
}
