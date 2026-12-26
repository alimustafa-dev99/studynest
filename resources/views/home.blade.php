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
                        <strong id="hero-course-total">{{ $courses->total() }}</strong>
                        {{ $courses->total() === 1 ? 'course' : 'courses' }} available to explore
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

                    <span class="course-count" id="course-count">
                        {{ $courses->total() }} available
                    </span>
                </div>

<form action="{{ route('home') }}" method="GET" class="course-filters" id="course-filters">
    <button
        type="button"
        class="mobile-filter-toggle"
        id="mobile-filter-toggle"
        aria-expanded="true"
        aria-controls="filter-fields"
    >
        <span>Search and filters</span>
        <span class="filter-toggle-icon" aria-hidden="true">−</span>
    </button>

    <div class="filter-fields" id="filter-fields">
        <div class="filter-field search-field">
            <label for="search">Search courses</label>
            <div class="search-input-wrap">
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by title or description..."
                    autocomplete="off"
                >
                <button
                    type="button"
                    class="search-clear"
                    id="search-clear"
                    aria-label="Clear search"
                    @if (!request('search')) hidden @endif
                >×</button>
            </div>
            <span class="search-status" id="search-status" role="status" aria-live="polite"></span>
        </div>

    <div class="filter-field">
        <label for="category">Category</label>
        <select id="category" name="category">
            <option value="">All categories</option>
            <option value="Programming" @selected(request('category') === 'Programming')>
                Programming
            </option>
            <option value="Web Development" @selected(request('category') === 'Web Development')>
                Web Development
            </option>
            <option value="Databases" @selected(request('category') === 'Databases')>
                Databases
            </option>
            <option value="Developer Tools" @selected(request('category') === 'Developer Tools')>
                Developer Tools
            </option>
            <option value="AI & Data Science" @selected(request('category') === 'AI & Data Science')>
                AI & Data Science
            </option>
        </select>
    </div>

    <div class="filter-field">
        <label for="level">Level</label>
        <select id="level" name="level">
            <option value="">All levels</option>
            <option value="beginner" @selected(request('level') === 'beginner')>
                Beginner
            </option>
            <option value="intermediate" @selected(request('level') === 'intermediate')>
                Intermediate
            </option>
            <option value="advanced" @selected(request('level') === 'advanced')>
                Advanced
            </option>
        </select>
    </div>

    <div class="filter-field">
        <label for="sort">Sort by</label>
        <select id="sort" name="sort">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>
                Newest first
            </option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>
                Price: low to high
            </option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>
                Price: high to low
            </option>
            <option value="title_asc" @selected(request('sort') === 'title_asc')>
                Title: A–Z
            </option>
        </select>
    </div>

    </div>

    <div class="filter-actions">
        <button type="submit" class="main-button" id="apply-filters">
            Apply filters
        </button>

        <a href="{{ route('home') }}" class="secondary-button">
            Clear all
        </a>
    </div>
</form>

<div id="course-results" class="course-results">
@if (request()->filled('search') || request()->filled('category') || request()->filled('level') || (request('sort') && request('sort') !== 'newest'))
    <div class="active-filters" aria-label="Active filters">
        <span class="active-filters-label">Active filters:</span>

        @if (request()->filled('search'))
            <span class="filter-chip">Search: “{{ request('search') }}”</span>
        @endif

        @if (request()->filled('category'))
            <span class="filter-chip">Category: {{ request('category') }}</span>
        @endif

        @if (request()->filled('level'))
            <span class="filter-chip">Level: {{ ucfirst(request('level')) }}</span>
        @endif

        @if (request('sort') && request('sort') !== 'newest')
            <span class="filter-chip">
                Sort: {{ ['price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'title_asc' => 'Title: A–Z'][request('sort')] ?? 'Newest first' }}
            </span>
        @endif

        <a href="{{ route('home') }}" class="clear-filters-link">Clear filters</a>
    </div>
@endif

<p class="results-summary" aria-live="polite">
    @if ($courses->total() === 0)
        No courses found
    @else
        {{ $courses->total() }} {{ $courses->total() === 1 ? 'course' : 'courses' }} found
        <span>· Showing {{ $courses->firstItem() }}–{{ $courses->lastItem() }}</span>
    @endif
</p>

<div class="course-grid" id="course-grid">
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
                            @if (request()->filled('search') || request()->filled('category') || request()->filled('level'))
                                <h3>No courses match your filters</h3>
                                <p>
                                    Try another search term or remove one or more filters to see more courses.
                                </p>
                                <a href="{{ route('home') }}" class="main-button">Clear all filters</a>
                            @else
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
                            @endif
                        </div>
                    @endforelse
                </div>

                @if ($courses->hasPages())
                    <div class="course-pagination">
                        {{ $courses->links() }}
                    </div>
                @endif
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('course-filters');
            const searchInput = document.getElementById('search');
            const clearSearchButton = document.getElementById('search-clear');
            const searchStatus = document.getElementById('search-status');
            const mobileToggle = document.getElementById('mobile-filter-toggle');
            const filterFields = document.getElementById('filter-fields');
            const filterActions = form.querySelector('.filter-actions');
            const results = document.getElementById('course-results');
            const searchDelay = 500;
            let searchTimer;

            function updateClearButton() {
                clearSearchButton.hidden = searchInput.value.length === 0;
            }

            function setLoading(isLoading, message = '') {
                form.setAttribute('aria-busy', String(isLoading));
                results.classList.toggle('is-loading', isLoading);
                searchStatus.textContent = message;

                const submitButton = document.getElementById('apply-filters');
                submitButton.disabled = isLoading;
                submitButton.textContent = isLoading ? 'Loading...' : 'Apply filters';
            }

            function buildFormUrl() {
                const url = new URL(form.action, window.location.origin);

                for (const [key, value] of new FormData(form).entries()) {
                    if (String(value).trim() !== '') {
                        url.searchParams.set(key, value);
                    }
                }

                // A new search/filter combination always starts on page one.
                url.searchParams.delete('page');
                return url;
            }

            async function loadResults(url, updateHistory = true) {
                setLoading(true, 'Updating courses...');

                try {
                    const response = await fetch(url.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('The course results could not be loaded.');
                    }

                    const html = await response.text();
                    const responseDocument = new DOMParser().parseFromString(html, 'text/html');
                    const newResults = responseDocument.getElementById('course-results');

                    if (!newResults) {
                        throw new Error('The course results section was missing.');
                    }

                    // Keep the controls in sync with the URL, including Back and Forward navigation.
                    responseDocument.querySelectorAll('#course-filters [name]').forEach(function (newControl) {
                        const currentControl = form.querySelector('[name="' + newControl.name + '"]');
                        if (currentControl) currentControl.value = newControl.value;
                    });

                    results.innerHTML = newResults.innerHTML;

                    const newCount = responseDocument.getElementById('course-count');
                    const currentCount = document.getElementById('course-count');
                    if (newCount && currentCount) currentCount.textContent = newCount.textContent;

                    const newHeroCount = responseDocument.getElementById('hero-course-total');
                    const currentHeroCount = document.getElementById('hero-course-total');
                    if (newHeroCount && currentHeroCount) currentHeroCount.textContent = newHeroCount.textContent;

                    if (updateHistory) {
                        window.history.pushState({}, '', url.toString());
                    }

                    searchStatus.textContent = '';
                    updateClearButton();
                } catch (error) {
                    // Fall back to a normal request if the background request fails.
                    window.location.href = url.toString();
                    return;
                } finally {
                    setLoading(false);
                }
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                clearTimeout(searchTimer);
                loadResults(buildFormUrl());
            });

            searchInput.addEventListener('input', function () {
                updateClearButton();
                clearTimeout(searchTimer);
                searchStatus.textContent = 'Searching shortly...';

                searchTimer = setTimeout(function () {
                    loadResults(buildFormUrl());
                }, searchDelay);
            });

            clearSearchButton.addEventListener('click', function () {
                clearTimeout(searchTimer);
                searchInput.value = '';
                updateClearButton();
                loadResults(buildFormUrl());
            });

            form.querySelectorAll('select').forEach(function (select) {
                select.addEventListener('change', function () {
                    clearTimeout(searchTimer);
                    loadResults(buildFormUrl());
                });
            });

            results.addEventListener('click', function (event) {
                const link = event.target.closest('.course-pagination a');
                if (!link) return;

                event.preventDefault();
                loadResults(new URL(link.href, window.location.origin));
            });

            window.addEventListener('popstate', function () {
                loadResults(new URL(window.location.href), false);
            });

            function setMobileFilterState(isExpanded) {
                const isMobile = window.matchMedia('(max-width: 600px)').matches;
                mobileToggle.setAttribute('aria-expanded', String(isExpanded));

                if (isMobile) {
                    filterFields.hidden = !isExpanded;
                    filterActions.hidden = !isExpanded;
                    mobileToggle.querySelector('.filter-toggle-icon').textContent = isExpanded ? '−' : '+';
                } else {
                    filterFields.hidden = false;
                    filterActions.hidden = false;
                }
            }

            mobileToggle.addEventListener('click', function () {
                const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
                setMobileFilterState(!isExpanded);
            });

            function syncMobileFilters() {
                setMobileFilterState(!window.matchMedia('(max-width: 600px)').matches);
            }

            window.addEventListener('resize', syncMobileFilters);
            updateClearButton();
            syncMobileFilters();
        });
    </script>
</body>
</html>
