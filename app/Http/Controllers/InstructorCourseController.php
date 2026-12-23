<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InstructorCourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())
            ->withCount('lessons')
            ->latest()
            ->get();

        return view('instructors.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('instructors.courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in([
                'Beginner', 'Intermediate', 'Advanced',
            ])],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $baseSlug = Str::slug($data['title']);
        $slug = $baseSlug;
        $number = 2;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $number++;
        }

        $data['slug'] = $slug;
        $data['instructor_id'] = auth()->id();
        $data['is_published'] = false;

        Course::create($data);

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $this->authorizeOwnership($course);

        return view('instructors.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeOwnership($course);

        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in([
                'Beginner', 'Intermediate', 'Advanced',
            ])],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        if ($data['title'] !== $course->title) {
            $baseSlug = Str::slug($data['title']);
            $slug = $baseSlug;
            $number = 2;

            while (
                Course::where('slug', $slug)
                    ->where('id', '!=', $course->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $number++;
            }

            $data['slug'] = $slug;
        }

        $course->update($data);

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function togglePublication(Course $course)
    {
        $this->authorizeOwnership($course);

        $course->update([
            'is_published' => ! $course->is_published,
        ]);

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'Course publication status updated.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeOwnership($course);

        $course->delete();

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    private function authorizeOwnership(Course $course): void
    {
        abort_unless(
            $course->instructor_id === auth()->id(),
            403,
            'You cannot manage another instructor’s course.'
        );
    }
}
