<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Lessons | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/roles.css') }}">
</head>
<body>
<div class="page">
    <a class="back-link"
       href="{{ route('instructor.courses.index') }}">
        &larr; Back to My Courses
    </a>

    <header class="page-heading">
        <p class="eyebrow">COURSE CONTENT</p>
        <h1>Manage Lessons</h1>
        <p class="muted">
            Manage the lessons for
            <strong>{{ $course->title }}</strong>.
        </p>
    </header>

    @if (session('success'))
        <div class="notice notice-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="notice notice-error" role="alert">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="content-card">
        <div class="section-heading">
            <div>
                <p class="eyebrow">NEW CONTENT</p>
                <h2>Add a lesson</h2>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('instructor.courses.lessons.store', $course) }}"
            class="lesson-form"
        >
            @csrf

            <div class="form-field">
                <label for="new-title">Lesson title</label>
                <input
                    id="new-title"
                    name="title"
                    type="text"
                    minlength="3"
                    maxlength="150"
                    value="{{ old('title') }}"
                    required
                >
                @error('title')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="new-content">Lesson content</label>
                <textarea
                    id="new-content"
                    name="content"
                    rows="5"
                    required
                >{{ old('content') }}</textarea>
                @error('content')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="new-video">Video URL (optional)</label>
                <input
                    id="new-video"
                    name="video_url"
                    type="url"
                    value="{{ old('video_url') }}"
                    placeholder="https://example.com/video"
                >
                @error('video_url')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <p class="muted">
                New lessons start as drafts. Publish them individually
                after reviewing their content.
            </p>

            <button class="primary-btn" type="submit">
                Add Lesson
            </button>
        </form>
    </section>

    <section class="content-card">
        <div class="section-heading">
            <div>
                <p class="eyebrow">COURSE CONTENT</p>
                <h2>Lessons ({{ $lessons->count() }})</h2>
            </div>
        </div>

        @forelse ($lessons as $lesson)
            <article class="lesson-item">
                <div class="lesson-topline">
                    <div>
                        <p class="eyebrow">
                            LESSON {{ $lesson->order }}
                        </p>
                        <h3>{{ $lesson->title }}</h3>
                    </div>

                    @if ($lesson->is_published)
                        <span class="status-badge status-published">
                            Published
                        </span>
                    @else
                        <span class="status-badge status-draft">
                            Draft
                        </span>
                    @endif
                </div>

                <details class="lesson-editor">
                    <summary>Edit lesson</summary>

                    <form
                        method="POST"
                        action="{{ route(
                            'instructor.courses.lessons.update',
                            [$course, $lesson]
                        ) }}"
                        class="lesson-form"
                    >
                        @csrf
                        @method('PUT')

                        <div class="form-field">
                            <label for="title-{{ $lesson->id }}">
                                Lesson title
                            </label>
                            <input
                                id="title-{{ $lesson->id }}"
                                name="title"
                                type="text"
                                minlength="3"
                                maxlength="150"
                                value="{{ $lesson->title }}"
                                required
                            >
                        </div>

                        <div class="form-field">
                            <label for="content-{{ $lesson->id }}">
                                Lesson content
                            </label>
                            <textarea
                                id="content-{{ $lesson->id }}"
                                name="content"
                                rows="5"
                                required
                            >{{ $lesson->content }}</textarea>
                        </div>

                        <div class="form-field">
                            <label for="video-{{ $lesson->id }}">
                                Video URL (optional)
                            </label>
                            <input
                                id="video-{{ $lesson->id }}"
                                name="video_url"
                                type="url"
                                value="{{ $lesson->video_url }}"
                            >
                        </div>

                        <div class="form-field checkbox-field">
                            <input
                                id="published-{{ $lesson->id }}"
                                type="checkbox"
                                name="is_published"
                                value="1"
                                @checked($lesson->is_published)
                            >
                            <label for="published-{{ $lesson->id }}">
                                Publish this lesson
                            </label>
                        </div>

                        <button class="primary-btn" type="submit">
                            Save Changes
                        </button>
                    </form>
                </details>

                <div class="lesson-actions">
                    <form
                        method="POST"
                        action="{{ route(
                            'instructor.courses.lessons.move',
                            [$course, $lesson]
                        ) }}"
                    >
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="direction" value="up">
                        <button
                            class="secondary-btn"
                            type="submit"
                            @disabled($loop->first)
                        >
                            Move Up
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route(
                            'instructor.courses.lessons.move',
                            [$course, $lesson]
                        ) }}"
                    >
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="direction" value="down">
                        <button
                            class="secondary-btn"
                            type="submit"
                            @disabled($loop->last)
                        >
                            Move Down
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route(
                            'instructor.courses.lessons.destroy',
                            [$course, $lesson]
                        ) }}"
                        onsubmit="return confirm('Delete this lesson permanently?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button class="danger-btn" type="submit">
                            Delete Lesson
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>No lessons yet</h3>
                <p class="muted">
                    Use the form above to create the first lesson
                    for this course.
                </p>
            </div>
        @endforelse
    </section>
</div>
</body>
</html>
