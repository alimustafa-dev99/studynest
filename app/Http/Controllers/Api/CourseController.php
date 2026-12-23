<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // List published courses for public users.
    public function index(): JsonResponse
    {
        $courses = Course::where('is_published', true)
            ->with('instructor:id,name')
            ->get();

        return response()->json([
            'data' => $courses,
        ], 200);
    }

    // Get one published course by its slug.
    
public function show(string $slug): JsonResponse
{
    $course = Course::where('slug', $slug)
        ->where('is_published', true)
        ->with([
            'instructor:id,name',
            'lessons' => function ($query) {
                $query->where('is_published', true)
                    ->select(['id', 'course_id', 'title', 'order']);
            },
        ])
        ->firstOrFail();

    return response()->json([
        'data' => $course,
    ], 200);
}


    // Create a course for the authenticated instructor.
    public function store(Request $request): JsonResponse
    {
        abort_unless(
        in_array($request->user()->role, ['instructor', 'admin'], true),
        403,
        'Only instructors and admins can create courses.'
    );
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'in:Beginner,Intermediate,Advanced'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $course = Course::create([
            ...$validated,
            'instructor_id' => $request->user()->id,
            'is_published' => false,
        ]);

        return response()->json([
            'message' => 'Course created successfully.',
            'data' => $course,
        ], 201);
    }

    // Update a course after checking ownership.
    public function update(Request $request, Course $course): JsonResponse
    {
        $this->authorizeCourseManagement($request, $course);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:5', 'max:100'],
            'description' => ['sometimes', 'required', 'string'],
            'category' => ['sometimes', 'required', 'string', 'max:100'],
            'level' => ['sometimes', 'required', 'string', 'in:Beginner,Intermediate,Advanced'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $course->update($validated);

        return response()->json([
            'message' => 'Course updated successfully.',
            'data' => $course->fresh(),
        ], 200);
    }

    // Delete a course after checking ownership.
    public function destroy(Request $request, Course $course): JsonResponse
    {
        $this->authorizeCourseManagement($request, $course);

        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully.',
        ], 200);
    }

    // Publish or unpublish a course.
    public function setPublished(
        Request $request,
        Course $course
    ): JsonResponse {
        $this->authorizeCourseManagement($request, $course);

        $validated = $request->validate([
            'is_published' => ['required', 'boolean'],
        ]);

        $course->update([
            'is_published' => $validated['is_published'],
        ]);

        return response()->json([
            'message' => 'Course publication status updated.',
            'data' => $course->fresh(),
        ], 200);
    }

    // Admins can manage all courses; instructors only their own.
    private function authorizeCourseManagement(
        Request $request,
        Course $course
    ): void {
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
            'You are not allowed to manage this course.'
        );
    }
}
