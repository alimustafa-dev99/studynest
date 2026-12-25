<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }} | StudyNest</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            color: #172033;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        nav {
            background: #171a21;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
        }

        .nav-link {
            font-size: 14px;
            color: #d1d5db;
        }

        main {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .course-hero {
            background: #171a21;
            color: white;
            padding: 38px;
            border-radius: 14px;
        }

        .category {
            color: #43c6d9;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        h1 {
            font-size: clamp(28px, 4vw, 42px);
            line-height: 1.2;
            margin: 12px 0;
        }

        .description {
            color: #d1d5db;
            max-width: 700px;
        }

        .metadata {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            margin-top: 25px;
            font-size: 14px;
            color: #e5e7eb;
        }

        .price {
            margin-top: 24px;
            font-size: 25px;
            font-weight: bold;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 24px;
            margin-top: 28px;
        }

        .panel {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
        }

        h2 {
            margin-top: 0;
            font-size: 21px;
        }

        .lesson {
            border: 1px solid #e5e7eb;
            padding: 15px;
            border-radius: 8px;
            margin-top: 12px;
        }

        .lesson-title {
            font-weight: bold;
        }

        .lesson-content {
            white-space: pre-wrap;
            color: #4b5563;
            margin-top: 10px;
        }

        .video-link {
            display: inline-block;
            margin-top: 10px;
            color: #2563eb;
        }

        .muted {
            color: #6b7280;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 12px;
        }

        footer {
            text-align: center;
            padding: 30px 20px;
            color: #6b7280;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .course-hero {
                padding: 25px;
            }

            .metadata {
                gap: 10px;
                flex-direction: column;
            }
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 12px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
        }

    .button:hover {
        background: #1d4ed8;
    }

    .button-secondary {
        background: #171a21;
    }

    .button-secondary:hover {
        background: #303744;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 20px;
    }
    </style>
</head>
<body>

<nav>
    <a class="brand" href="{{ route('home') }}">StudyNest</a>
    <a class="nav-link" href="{{ route('home') }}">Browse courses</a>
</nav>

<main>
    @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif
    <section class="course-hero">
        <div class="category">{{ $course->category }}</div>

        <h1>{{ $course->title }}</h1>

        <p class="description">{{ $course->description }}</p>

        <div class="metadata">
            <span>Instructor: {{ $course->instructor->name ?? 'StudyNest Instructor' }}</span>
            <span>Level: {{ ucfirst($course->level) }}</span>
            <span>{{ $lessons->count() }} published lessons</span>
        </div>

        <div class="price">
            @if((float) $course->price == 0)
                Free
            @else
                PKR {{ number_format((float) $course->price, 2) }}
            @endif
        </div>
    </section>

    <div class="content-grid">
        <section class="panel">
            <h2>Course lessons</h2>

            <p class="muted">
                @if($isEnrolled)
                    You are enrolled. Your available lesson content is shown below.
                @else
                    Preview the published lesson titles before enrolling.
                @endif
            </p>

                        
            @forelse($lessons as $index => $lesson)
                <article class="lesson">
                    <div class="lesson-title">
                        {{ $index + 1 }}. {{ $lesson->title }}
                    </div>

                    @if($isEnrolled)
                        <p class="muted">
                            Open this lesson to view its content and track your progress.
                        </p>

                        <a class="button"
                        href="{{ route('lessons.show', $lesson) }}">
                            Open Lesson →
                        </a>
                    @else
                        <p class="muted">
                            Enroll in this course to access the lesson.
                        </p>
                    @endif
                </article>
            @empty
                <p class="muted">No published lessons are available yet.</p>
            @endforelse
        </section>

        
    <aside class="panel">
        <h2>About this course</h2>

        <p><strong>Category:</strong> {{ $course->category }}</p>
        <p><strong>Level:</strong> {{ ucfirst($course->level) }}</p>
        <p>
            <strong>Instructor:</strong>
            {{ $course->instructor->name ?? 'StudyNest Instructor' }}
        </p>

        @if($isEnrolled)
            <p class="muted">
                You're enrolled! Continue where you left off.
            </p>

            <a href="{{ route('student.learning') }}"
            class="button button-secondary">
                Continue Learning
            </a>

        @elseif(auth()->check() && auth()->user()->role === 'student')

            <p class="muted">
                Enroll now to access this course's lessons.
            </p>

            <form action="{{ route('student.courses.enroll', $course->id) }}"
                method="POST">
                @csrf

                <button type="submit" class="button">
                    @if((float) $course->price == 0)
                        Enroll for Free
                    @else
                        Enroll Now — PKR {{ number_format((float) $course->price, 2) }}
                    @endif
                </button>
            </form>

        @elseif(!auth()->check())

            <p class="muted">
                Log in as a student to enroll and start learning.
            </p>

            <a href="{{ route('login') }}" class="button">
                Log in to Enroll
            </a>

        @else

            <p class="muted">
                Enrollment is available to student accounts.
            </p>

        @endif
    </aside>

    </div>
</main>

<footer>
    StudyNest — Learn something new every day.
</footer>

</body>
</html>
