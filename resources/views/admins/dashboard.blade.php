<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/roles.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">StudyNest<span>.</span></a>
    <div class="user-info">
        <span>{{ auth()->user()->name }}</span>
        <span class="role-label">Administrator</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-secondary" type="submit">Log out</button>
        </form>
    </div>
</header>

<main class="page">
    <section class="hero-panel admin-hero">
        <p class="eyebrow">PLATFORM OVERVIEW</p>
        <h1>StudyNest administration</h1>
        <p>Monitor platform activity and review recently created courses.</p>
    </section>

    <section class="stats-grid">
        <article class="stat-card">
            <span class="stat-label">Total users</span>
            <strong class="stat-number">{{ $stats['users'] }}</strong>
            <span class="muted">Registered accounts</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Students</span>
            <strong class="stat-number">{{ $stats['students'] }}</strong>
            <span class="muted">Learner accounts</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Instructors</span>
            <strong class="stat-number">{{ $stats['instructors'] }}</strong>
            <span class="muted">Teaching accounts</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Published courses</span>
            <strong class="stat-number">{{ $stats['published'] }}</strong>
            <span class="muted">Publicly available</span>
        </article>
    </section>

    <section class="content-card table-card">
        <div class="section-heading">
            <div>
                <p class="eyebrow">PLATFORM CONTENT</p>
                <h2>Recently created courses</h2>
            </div>
            <span class="muted">{{ $stats['courses'] }} total courses</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Instructor</th>
                        <th>Level</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentCourses as $course)
                        <tr>
                            <td>
                                <strong>{{ $course->title }}</strong>
                                <small>{{ $course->category }}</small>
                            </td>
                            <td>{{ $course->instructor?->name ?? 'Unknown' }}</td>
                            <td>{{ $course->level }}</td>
                            <td>
                                {{ (float) $course->price == 0 ? 'Free' : 'PKR ' . number_format((float) $course->price, 2) }}
                            </td>
                            <td>
                                <span class="status {{ $course->is_published ? 'published' : 'draft' }}">
                                    {{ $course->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No courses have been created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer class="footer">StudyNest · Platform administration.</footer>
</body>
</html>
