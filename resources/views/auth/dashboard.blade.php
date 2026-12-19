<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="brand">StudyNest</a>

            <h1>Welcome, {{ Auth::user()->name }}!</h1>

            <p class="subtitle">
                You are successfully logged in.
            </p>

            <div class="form-group">
                <label>Your email</label>
                <p>{{ Auth::user()->email }}</p>
            </div>

            <div class="form-group">
                <label>Your role</label>
                <p>{{ ucfirst(Auth::user()->role) }}</p>
            </div>

            <a href="{{ route('home') }}" class="submit-btn">
                Browse courses
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="toggle-password">
                    Logout
                </button>
            </form>
        </div>
    </div>
</body>
</html>