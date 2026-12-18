# StudyNest

StudyNest is a simple online learning platform built with Laravel and MySQL. The idea behind this project is to give students a place to explore courses and learn about different subjects.

I'm building this project as part of my full-stack development work. For now, it focuses on the course catalog, database structure, and sample learning data.

## What it includes

- A homepage that displays courses from the database.
- Course details such as category, level, price, and instructor.
- Separate database tables for users, courses, lessons, and enrollments.
- User roles for students, instructors, and admins.
- Sample data to test the application.
- A responsive layout that works on desktop and mobile screens.

## Technologies used

- PHP
- Laravel
- MySQL
- Blade
- HTML and CSS
- Git and GitHub

## Project structure

- `app/Models/` — Models and database relationships.
- `app/Http/Controllers/` — Handles requests and prepares data for the pages.
- `database/migrations/` — Defines the database tables.
- `database/seeders/` — Adds sample data.
- `resources/views/` — Contains the Blade templates.
- `public/css/` — Contains the stylesheet for the homepage.
- `docs/ARCHITECTURE.md` — Explains the project structure and design.

## Getting started

Make sure PHP, Composer, and MySQL are installed on your computer.

1. Clone the repository:

   ```bash
   git clone YOUR_GITHUB_REPOSITORY_URL
   ```

2. Open the project folder:

   ```bash
   cd StudyNest
   ```

3. Install the dependencies:

   ```bash
   composer install
   ```

4. Create your local environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Open `.env` and configure your database name, username, and password.

7. Run the migrations and add the sample data:

   ```bash
   php artisan migrate --seed
   ```

   If `StudyNestSeeder` is not called from `DatabaseSeeder`, run this instead:

   ```bash
   php artisan db:seed --class=StudyNestSeeder
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

9. Open the local URL shown in the terminal, usually `http://127.0.0.1:8000`.

## Sample data

The project includes fictional users, courses, lessons, and enrollments for testing. The seeder can be used to populate a fresh database.

## Current status

The database migrations and initial course catalog are in place. The homepage retrieves course information through Laravel rather than relying on a hardcoded list.

This is an early version of StudyNest, and additional learning features can be added as the project develops.

## Author

Ali Mustafa

GitHub: https://github.com/alimustafa-dev99
