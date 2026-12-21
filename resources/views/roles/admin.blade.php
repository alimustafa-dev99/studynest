
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/role-pages.css') }}">
</head>
<body>
    <header class="topbar">
        <a href="{{ route('home') }}" class="brand">StudyNest</a>
        <div class="user-info">
            {{ Auth::user()->name }}
            <span class="role-label">Admin</span>
        </div>
    </header>

    <main class="page">
        <a href="{{ route('dashboard') }}" class="back-link">&larr; Dashboard</a>

        <section class="welcome">
            <p class="eyebrow">ADMINISTRATION</p>
            <h1>Admin Panel</h1>
            <p>Welcome, {{ Auth::user()->name }}. This area is reserved for administrators.</p>
        </section>

        <section class="content-card">
            <h2>System overview</h2>
            <p>Administrative tools and platform statistics will be added here in a future stage.</p>
            <div class="info-row">
                <span>Signed-in account</span>
                <strong>{{ Auth::user()->email }}</strong>
            </div>
            <div class="info-row">
                <span>Access level</span>
                <strong>Administrator</strong>
            </div>
        </section>
    </main>

    <footer class="footer">StudyNest &copy; {{ date('Y') }}</footer>
</body>
</html>
