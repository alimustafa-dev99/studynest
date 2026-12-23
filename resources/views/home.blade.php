
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyNest — Discover Your Next Skill</title>
    <meta name="description" content="Discover programming, web development, and other practical courses on StudyNest.">

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="logo">
                StudyNest<span>.</span>
            </a>

            <nav aria-label="Main navigation">
                <a href="{{ route('home') }}" class="active">Home</a>
                <a href="#courses">Courses</a>
                <a href="#about">About us</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="user-link">
                        {{ Auth::user()->name }}
                        <span>({{ ucfirst(Auth::user()->role) }})</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="header-button">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="header-button">
                        Get started
                    </a>
                @endauth
            </nav>

            <a href="#courses" class="header-button desktop-cta">
                Explore courses
            </a>
        </div>
    </header>

    <main>
        <section class="welcome-section">
            <div class="container welcome-inner">
                <div class="welcome-text">
                    <p class="small-heading">YOUR NEXT CHAPTER STARTS HERE</p>

                    <h1>
                        Learn something new.
                        <span>Build something better.</span>
                    </h1>

                    <p class="welcome-description">
                        Explore practical courses, strengthen your skills,
                        and make progress toward your goals — one lesson at a time.
                    </p>

                    <div class="hero-actions">
                        <a href="#courses" class="main-button">
                            Explore courses
                        </a>

                        @guest
                            <a href="{{ route('register') }}" class="secondary-button">
                                Create an account
                            </a>
                        @endguest
                    </div>

                    <p class="welcome-count">
                        <strong>{{ $courses->count() }}</strong>
                        {{ $courses->count() === 1 ? 'course' : 'courses' }} available to explore
                    </p>
                </div>

                <div class="welcome-image" aria-label="Illustration representing books and learning">
                    <div class="book book-one"></div>
                    <div class="book book-two"></div>
                    <div class="book book-three"></div>
                    <div class="pencil"></div>

                    <div class="image-caption">
                        <span>SMALL STEPS. REAL PROGRESS.</span>
                        <strong>Grow every day.</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="courses-section" id="courses">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="small-heading">FIND YOUR NEXT SKILL</p>
                        <h2>Explore our courses</h2>
                        <p class="section-subtitle">
                            Discover something interesting and start learning.
                        </p>
                    </div>

                    <span class="course-count">
                        {{ $courses->count() }} available
                    </span>
                </div>

                <div class="course-grid">
                    @forelse ($courses as $course)
                        <article class="course-card">
                            <div class="course-card-header">
                                <span class="category-label">
                                    {{ $course->category }}
                                </span>

                                <span class="level-label">
                                    {{ ucfirst($course->level) }}
                                </span>
                            </div>

                            <h3>
                                <a
                                    class="course-title-link"
                                    href="{{ route('courses.show', ['slug' => $course->slug]) }}"
                                >
                                    {{ $course->title }}
                                </a>
                            </h3>

                            <p class="course-description">
                                {{ \Illuminate\Support\Str::limit($course->description, 140) }}
                            </p>

                            <div class="course-info">
                                <div class="instructor-info">
                                    <div class="instructor-avatar" aria-hidden="true">
                                        {{ strtoupper(substr($course->instructor?->name ?? 'I', 0, 1)) }}
                                    </div>

                                    <div>
                                        <span class="info-label">Instructor</span>
                                        <p>
                                            {{ $course->instructor?->name ?? 'Not assigned' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="price">
                                    @if ((float) $course->price == 0)
                                        Free
                                    @else
                                        Rs. {{ number_format((float) $course->price, 2) }}
                                    @endif
                                </div>
                            </div>

                            <div class="course-card-footer">
                                <a
                                    href="{{ route('courses.show', ['slug' => $course->slug]) }}"
                                    class="course-action"
                                    aria-label="View {{ $course->title }} course details"
                                >
                                    View course details
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state">
                            <h3>Courses are coming soon</h3>
                            <p>
                                There aren't any published courses available right now.
                                Please check back later.
                            </p>

                            @guest
                                <a href="{{ route('register') }}" class="main-button">
                                    Join StudyNest
                                </a>
                            @endguest
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="about-section" id="about">
            <div class="container about-inner">
                <div>
                    <p class="small-heading">ABOUT STUDYNEST</p>
                    <h2>A place to learn, practise, and grow.</h2>
                </div>

                <div class="about-content">
                    <p>
                        StudyNest helps students discover courses in programming,
                        web development, databases, and other useful subjects.
                        Our goal is to make learning easier to access and easier
                        to fit into your daily routine.
                    </p>

                    <a href="#courses" class="about-link">
                        Find a course <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a href="{{ route('home') }}" class="logo">
                StudyNest<span>.</span>
            </a>

            <p>Learn at your own pace.</p>

            <small>&copy; {{ date('Y') }} StudyNest. All rights reserved.</small>
        </div>
    </footer>

</body>
</html>
