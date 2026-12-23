<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course | StudyNest</title>
    <link rel="stylesheet" href="{{ asset('css/roles.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('instructor.dashboard') }}">StudyNest<span>.</span></a>
    <span class="role-label">Instructor workspace</span>
</header>

<main class="page form-page">
    <a class="back-link" href="{{ route('instructor.courses.index') }}">← My courses</a>

    <section class="form-card">
        <p class="eyebrow">NEW LEARNING EXPERIENCE</p>
        <h1>Create a course</h1>
        <p class="muted">Your course will remain a draft until you publish it.</p>

        <form method="POST" action="{{ route('instructor.courses.store') }}">
            @csrf

            <div class="field">
                <label for="title">Course title</label>
                <input id="title" name="title" value="{{ old('title') }}"
                       minlength="5" maxlength="100" required>
                @error('title') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                @error('description') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="category">Category</label>
                    <input id="category" name="category" value="{{ old('category') }}"
                           maxlength="100" required>
                    @error('category') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="level">Level</label>
                    <select id="level" name="level" required>
                        <option value="">Choose a level</option>
                        @foreach (['Beginner', 'Intermediate', 'Advanced'] as $level)
                            <option value="{{ $level }}" @selected(old('level') === $level)>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                    @error('level') <small class="field-error">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="field">
                <label for="price">Price (PKR)</label>
                <input id="price" type="number" name="price" min="0" step="0.01"
                       value="{{ old('price', '0') }}" required>
                @error('price') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('instructor.courses.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save draft</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
