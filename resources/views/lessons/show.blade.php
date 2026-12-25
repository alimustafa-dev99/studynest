<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $lesson->title }} | StudyNest</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f5f7fb; color: #172033; font-family: Arial, sans-serif; line-height: 1.6; }
        nav { background: #171a21; color: white; padding: 16px 6%; }
        nav a { color: white; text-decoration: none; }
        main { max-width: 900px; margin: 32px auto; padding: 0 18px; }
        .panel { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; margin-bottom: 20px; }
        .video { background: #171a21; color: #d1d5db; border-radius: 10px; min-height: 220px; display: grid; place-items: center; text-align: center; padding: 20px; }
        .content { white-space: pre-wrap; overflow-wrap: anywhere; }
        .button { display: inline-block; padding: 10px 15px; margin: 5px 5px 5px 0; border: 0; border-radius: 7px; background: #2563eb; color: white; text-decoration: none; cursor: pointer; font-size: 14px; }
        .secondary { background: #303744; }
        .alert { padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534; margin-bottom: 16px; }
        .muted { color: #6b7280; }
        @media(max-width: 600px) { .panel { padding: 17px; } .video { min-height: 160px; } }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('courses.show', $lesson->course->slug) }}">← Back to course</a>
</nav>

<main>
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <section class="panel">
        <p class="muted">{{ $lesson->course->title }}</p>
        <h1>{{ $lesson->title }}</h1>

        <div class="video">
            <div>
                <h2>Lesson video</h2>
                <p>Video content will appear here when available.</p>
            </div>
        </div>

        @if($lesson->video_url)
            <p><a href="{{ $lesson->video_url }}" target="_blank" rel="noopener noreferrer">Open video resource</a></p>
        @endif
    </section>

    <section class="panel">
        <h2>Lesson content</h2>
        <div class="content">{{ $lesson->content }}</div>
    </section>

    @if(auth()->user()->role === 'student')
        <section class="panel">
            <h2>Your progress</h2>

            @if($isCompleted)
                <p>✓ You completed this lesson.</p>
                <form method="POST" action="{{ route('student.lessons.uncomplete', $lesson) }}">
                    @csrf
                    @method('DELETE')
                    <button class="button secondary" type="submit">Mark as incomplete</button>
                </form>
            @else
                <form method="POST" action="{{ route('student.lessons.complete', $lesson) }}">
                    @csrf
                    <button class="button" type="submit">Mark as complete</button>
                </form>
            @endif
        </section>
    @endif

    <section class="panel">
        @if($previousLesson)
            <a class="button secondary" href="{{ route('lessons.show', $previousLesson) }}">← Previous lesson</a>
        @endif

        @if($nextLesson)
            <a class="button" href="{{ route('lessons.show', $nextLesson) }}">Next lesson →</a>
        @else
            <p class="muted">You've reached the last published lesson.</p>
        @endif
    </section>
</main>
</body>
</html>
