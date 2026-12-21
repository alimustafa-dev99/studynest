
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyNest - Online Learning</title>

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="logo">
                StudyNest<span>.</span>
            </a>

            <nav>
                <a href="{{ route('home') }}" class="active">Home</a>
                <a href="#about">About us</a>

                @auth
                <a>
                    {{ Auth::user()->name }}
                    ({{ ucfirst(Auth::user()->role) }})
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                        <button type="submit" class="header-button">Logout</button>
                </form>
                @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="header-button">Register</a>
                @endauth
            </nav>

            <a href="#courses" class="header-button">View courses</a>
        </div>
    </header>

    <main>
        <section class="welcome-section">
            <div class="container welcome-inner">
                <div class="welcome-text">
                    <p class="small-heading">YOUR LEARNING STARTS HERE</p>

                    <h1>Make time to learn <span>something new.</span></h1>

                    <p class="welcome-description">
                        Explore practical courses, learn new skills, and
                        take the next step in your education with StudyNest.
                    </p>

                    <a href="#courses" class="main-button">Explore all courses</a>

                    <p class="welcome-count">
                        <strong>{{ $courses->count() }}</strong>
                        courses currently available
                    </p>
                </div>

                <div class="welcome-image">
                    <div class="book book-one"></div>
                    <div class="book book-two"></div>
                    <div class="book book-three"></div>
                    <div class="pencil"></div>

                    <div class="image-caption">
                        <span>STUDY A LITTLE</span>
                        <strong>Grow every day.</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="courses-section" id="courses">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="small-heading">START LEARNING</p>
                        <h2>Popular courses</h2>
                    </div>

                    <p class="section-subtitle">
                        Find a subject that interests you.
                    </p>
                </div>

                <div class="course-grid">
                    @forelse ($courses as $course)
                        <article class="course-card">
                            <div class="course-card-header">
                                <span class="category-label">
                                    {{ $course->category }}
                                </span>

                                <span class="level-label">
                                    {{ $course->level }}
                                </span>
                            </div>

                            <h3>{{ $course->title }}</h3>

                            <p class="course-description">
                                {{ $course->description }}
                            </p>

                            <div class="course-info">
                                <div class="instructor-info">
                                    <div class="instructor-avatar">
                                        {{ strtoupper(substr($course->instructor?->name ?? 'I', 0, 1)) }}
                                    </div>

                                    <div>
                                        <span class="info-label">Instructor</span>
                                        <p>{{ $course->instructor?->name ?? 'Not assigned' }}</p>
                                    </div>
                                </div>

                                <div class="price">
                                    @if ((float) $course->price == 0)
                                        Free
                                    @else
                                        Rs. {{ number_format((float) $course->price, 0) }}
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state">
                            <h3>No courses available</h3>
                            <p>Please check back later for new courses.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="about-section" id="about">
            <div class="container about-inner">
                <div>
                    <p class="small-heading">ABOUT US</p>
                    <h2>A simple place to learn and improve.</h2>
                </div>

                <p>
                    StudyNest helps students discover courses in programming,
                    web development, databases, and other useful subjects.
                    Our goal is to make learning easier to access and easier
                    to fit into your daily routine.
                </p>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a href="{{ route('home') }}" class="logo">
                StudyNest<span>.</span>
            </a>

            <p>Learn at your own pace.</p>

            <small>&copy; {{ date('Y') }} StudyNest</small>
        </div>
    </footer>

</body>
</html>
