<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Learning | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/roles.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">StudyNest<span>.</span></a>
    <div class="user-info">
        <span>{{ auth()->user()->name }}</span>
        <span class="role-label">Student</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-secondary" type="submit">Log out</button>
        </form>
    </div>
</header>

<main class="page">
    <section class="hero-panel student-hero">
        <p class="eyebrow">YOUR LEARNING SPACE</p>
        <h1>Keep moving forward, {{ auth()->user()->name }}.</h1>
        <p>Build your skills one lesson at a time. Your enrolled courses will appear here.</p>
        <a class="btn btn-primary" href="{{ route('home') }}">Explore courses</a>
    </section>

    <section class="course-grid" style="margin: 24px 0;">
        <article class="course-card">
            <p class="muted">Courses enrolled</p>
            <h2>{{ $stats['enrolled'] }}</h2>
        </article>

        <article class="course-card">
            <p class="muted">Lessons completed</p>
            <h2>{{ $stats['completed'] }}</h2>
        </article>

        <article class="course-card">
            <p class="muted">Average progress</p>
            <h2>{{ $stats['average_progress'] }}%</h2>
        </article>
    </section>


    <section class="section-heading">
        <div>
            <p class="eyebrow">YOUR CLASSROOM</p>
            <h2>My learning</h2>
        </div>
        <span class="muted">{{ $enrollments->count() }} enrolled courses</span>
    </section>

    <section class="course-grid">
        @forelse ($enrollments as $enrollment)
            @if ($enrollment->course && $enrollment->course->is_published)
                <article class="course-card">
                    <div class="card-top">
                        <span class="category">{{ $enrollment->course->category }}</span>
                        <span class="status published">Enrolled</span>
                    </div>
                    <h2>{{ $enrollment->course->title }}</h2>
                    <p class="muted course-description">
                        {{ $enrollment->course->description }}
                    </p>
                    <div class="course-meta">
                        <span>{{ $enrollment->course->level }}</span>
                        <span>
                            {{ $enrollment->course->instructor?->name ?? 'StudyNest instructor' }}
                        </span>
                    </div>
                        <div style="margin: 18px 0;">
                            <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                                <strong>Course progress</strong>
                                <strong>{{ $enrollment->calculated_progress }}%</strong>
                            </div>

                            <div style="height:8px; background:#e5e7eb; border-radius:10px; overflow:hidden;">
                                <div style="height:100%; width:{{ $enrollment->calculated_progress }}%; background:#43c6d9; border-radius:10px;"></div>
                            </div>

                            <p class="muted">
                                {{ $enrollment->completed_lessons }} of
                                {{ $enrollment->total_lessons }} lessons completed
                            </p>
                        </div>

                        @if($enrollment->next_lesson)
                            <a class="btn btn-secondary btn-full"
                            href="{{ route('lessons.show', $enrollment->next_lesson) }}">
                                @if($enrollment->calculated_progress >= 100)
                                    Review Course
                                @else
                                    Continue Learning →
                                @endif
                            </a>
                        @else
                            <a class="btn btn-secondary btn-full"
                            href="{{ route('courses.show', $enrollment->course->slug) }}">
                                View Course
                            </a>
                        @endif

                </article>
            @endif
        @empty
            <div class="empty-state">
                <h2>Your learning journey begins here.</h2>
                <p class="muted">You haven't enrolled in a course yet. Explore the course catalog to find something worth learning.</p>
                <a class="btn btn-primary" href="{{ route('home') }}">Explore courses</a>
            </div>
        @endforelse
    </section>
</main>
<footer class="footer">StudyNest · Learn at your own pace.</footer>
</body>
</html>
