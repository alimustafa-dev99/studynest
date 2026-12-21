
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/role-pages.css') }}">
</head>
<body>
    <header class="topbar">
        <a href="{{ route('home') }}" class="brand">StudyNest</a>
        <div class="user-info">
            {{ Auth::user()->name }}
            <span class="role-label">Instructor</span>
        </div>
    </header>

    <main class="page">
        <a href="{{ route('dashboard') }}" class="back-link">&larr; Dashboard</a>

        <section class="welcome">
            <p class="eyebrow">INSTRUCTOR AREA</p>
            <h1>My Courses</h1>
            <p>Welcome, {{ Auth::user()->name }}. Manage your teaching work from here.</p>
        </section>

        <section class="content-card">
            <h2>Course management</h2>
            <p>Your courses and teaching tools will appear here when course management is implemented.</p>
            <a href="{{ route('home') }}" class="primary-btn">View course listings</a>
        </section>
    </main>

    <footer class="footer">StudyNest &copy; {{ date('Y') }}</footer>
</body>
</html>
