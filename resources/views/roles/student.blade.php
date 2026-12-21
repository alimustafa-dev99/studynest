
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Learning | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/role-pages.css') }}">
</head>
<body>
    <header class="topbar">
        <a href="{{ route('home') }}" class="brand">StudyNest</a>
        <div class="user-info">
            {{ Auth::user()->name }}
            <span class="role-label">Student</span>
        </div>
    </header>

    <main class="page">
        <a href="{{ route('dashboard') }}" class="back-link">&larr; Dashboard</a>

        <section class="welcome">
            <p class="eyebrow">STUDENT AREA</p>
            <h1>My Learning</h1>
            <p>Welcome back, {{ Auth::user()->name }}. Keep track of your learning here.</p>
        </section>

        <section class="content-card">
            <h2>Your courses</h2>
            <p>Your enrolled courses will appear here when course enrollment is implemented.</p>
            <a href="{{ route('home') }}" class="primary-btn">Browse courses</a>
        </section>
    </main>

    <footer class="footer">StudyNest &copy; {{ date('Y') }}</footer>
</body>
</html>
