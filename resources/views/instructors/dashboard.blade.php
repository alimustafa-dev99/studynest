
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/roles.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">StudyNest<span>.</span></a>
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
    <section class="hero-panel">
        <p class="eyebrow">INSTRUCTOR WORKSPACE</p>
        <h1>Teach something meaningful, {{ auth()->user()->name }}.</h1>
        <p>Manage your courses, keep your content organized, and prepare your next lesson.</p>
        <a class="btn btn-primary" href="{{ route('instructor.courses.create') }}">+ Create a course</a>
        <a class="btn btn-light" href="{{ route('instructor.courses.index') }}">Manage courses</a>
    </section>

    <section class="stats-grid">
        <article class="stat-card">
            <span class="stat-label">Total courses</span>
            <strong class="stat-number">{{ $stats['total'] }}</strong>
            <span class="muted">Courses you own</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Published</span>
            <strong class="stat-number">{{ $stats['published'] }}</strong>
            <span class="muted">Visible to students</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Drafts</span>
            <strong class="stat-number">{{ $stats['drafts'] }}</strong>
            <span class="muted">Still in preparation</span>
        </article>
    </section>

    <section class="section-heading">
        <div>
            <p class="eyebrow">YOUR CONTENT</p>
            <h2>Recently updated courses</h2>
        </div>
        <a class="text-link" href="{{ route('instructor.courses.index') }}">View all →</a>
    </section>

    <section class="course-grid">
        @forelse ($courses->take(3) as $course)
            <article class="course-card">
                <div class="card-top">
                    <span class="category">{{ $course->category }}</span>
                    <span class="status {{ $course->is_published ? 'published' : 'draft' }}">
                        {{ $course->is_published ? 'Published' : 'Draft' }}
                    </span>
                </div>
                <h2>{{ $course->title }}</h2>
                <p class="muted course-description">{{ $course->description }}</p>
                <div class="course-meta">
                    <span>{{ $course->level }}</span>
                    <span>{{ $course->lessons_count }} lessons</span>
                </div>
                <a class="btn btn-secondary btn-full"
                   href="{{ route('instructor.courses.edit', $course) }}">Edit course</a>
            </article>
        @empty
            <div class="empty-state">
                <h2>Your first course starts here.</h2>
                <p class="muted">Create a course, add useful lessons, and publish it when it's ready.</p>
                <a class="btn btn-primary" href="{{ route('instructor.courses.create') }}">Create course</a>
            </div>
        @endforelse
    </section>
</main>
<footer class="footer">StudyNest · Built for learning and teaching.</footer>
</body>
</html>
