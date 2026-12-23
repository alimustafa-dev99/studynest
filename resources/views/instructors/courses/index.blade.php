<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/roles.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('instructor.dashboard') }}">StudyNest<span>.</span></a>
    <div class="user-info">
        <span>{{ auth()->user()->name }}</span>
        <span class="role-label">Instructor</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-secondary" type="submit">Log out</button>
        </form>
    </div>
</header>

<main class="page">
    <a class="back-link" href="{{ route('instructor.dashboard') }}">← Dashboard</a>

    <section class="page-heading">
        <div>
            <p class="eyebrow">INSTRUCTOR WORKSPACE</p>
            <h1>My courses</h1>
            <p class="muted">Create, organize and publish your learning content.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('instructor.courses.create') }}">
            + Create course
        </a>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            Please correct the form errors and try again.
        </div>
    @endif

    <section class="course-grid">
        @forelse ($courses as $course)
            <article class="course-card">
                <div class="card-top">
                    <span class="category">{{ $course->category }}</span>
                    <span class="status {{ $course->is_published ? 'published' : 'draft' }}">
                        {{ $course->is_published ? 'Published' : 'Draft' }}
                    </span>
                </div>

                <h2>{{ $course->title }}</h2>
                <p class="muted course-description">
                    {{ $course->description }}
                </p>

                <div class="course-meta">
                    <span>{{ $course->level }}</span>
                    <strong>
                        {{ (float) $course->price == 0 ? 'Free' : 'PKR ' . number_format((float) $course->price, 2) }}
                    </strong>
                </div>

                <div class="course-meta">
                    <span>{{ $course->lessons_count }} lessons</span>
                    <span>Created {{ $course->created_at->format('d M Y') }}</span>
                </div>

                <div class="card-actions">
                    <a class="btn btn-secondary"
                       href="{{ route('instructor.courses.edit', $course) }}">Edit</a>
                    <a class="secondary-btn"
                        href="{{ route('instructor.courses.lessons.index', $course) }}"
                    >
                        Manage Lessons
                    </a>   

                    <form method="POST"
                          action="{{ route('instructor.courses.publication', $course) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-secondary" type="submit">
                            {{ $course->is_published ? 'Unpublish' : 'Publish' }}
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('instructor.courses.destroy', $course) }}"
                          onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <div class="empty-symbol">＋</div>
                <h2>Your teaching journey starts here</h2>
                <p class="muted">You haven't created a course yet. Create your first course to get started.</p>
                <a class="btn btn-primary" href="{{ route('instructor.courses.create') }}">
                    Create your first course
                </a>
            </div>
        @endforelse
    </section>
</main>

<footer class="footer">StudyNest · Teach what you know.</footer>
</body>
</html>
