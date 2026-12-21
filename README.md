# StudyNest

StudyNest is a web-based learning platform built with Laravel and MySQL. It is designed to help students explore courses and provide instructors with a place to organize learning materials.

I'm building this project as part of my full-stack development journey. So far, I've worked on the database structure, sample learning data, user authentication, and role-based access control.

## Features

- A homepage that displays courses from the database.
- Course information, including category, level, price, and instructor.
- User registration and login with validation.
- Secure password hashing using Laravel's built-in support.
- Session handling for login and logout.
- Protected pages for authenticated users.
- Role-based access for students, instructors, and admins.
- Login rate limiting to reduce repeated failed login attempts.
- Separate database tables for users, courses, lessons, and enrollments.
- Seeded sample data for development and testing.
- A responsive interface for desktop and mobile screens.

## Technologies Used

- **PHP** — Backend programming language.
- **Laravel** — Application framework.
- **MySQL** — Database.
- **Eloquent ORM** — Database queries and model relationships.
- **Blade** — Server-side page rendering.
- **HTML, CSS, and JavaScript** — User interface and interactivity.
- **Git and GitHub** — Version control.
- **Laravel Pint** — PHP code formatting.

## Project Structure

- `app/Models/` — Models and database relationships.
- `app/Http/Controllers/` — Handles application requests.
- `app/Http/Middleware/` — Includes role-based access checks.
- `database/migrations/` — Defines the database structure.
- `database/seeders/` — Adds sample users, courses, lessons, and enrollments.
- `resources/views/` — Contains Blade templates.
- `public/css/` — Contains the application's stylesheets.
- `routes/web.php` — Defines website routes.
- `bootstrap/app.php` — Contains application configuration and middleware registration.
- `docs/ARCHITECTURE.md` — Explains the application structure and design decisions.
- `docs/AUTH.md` — Documents authentication, authorization, and security features.

## Getting Started

### Requirements

Make sure you have the following installed:

- PHP
- Composer
- MySQL
- Git

### 1. Clone the repository

```bash
git clone https://github.com/alimustafa-dev99/studynest.git
cd StudyNest
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

Create a local environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the database

Open the `.env` file and configure your MySQL database settings.

For example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=studynest
DB_USERNAME=root
DB_PASSWORD=
```

Use the database username and password configured on your own computer.

Create the `studynest` database in MySQL before running the migrations.

### 5. Run migrations and seed the database

```bash
php artisan migrate
php artisan db:seed --class=StudyNestSeeder
```

The seeder adds sample users, courses, lessons, and enrollments. If the seeder is already registered in `DatabaseSeeder`, you can use `php artisan migrate --seed` instead on a fresh database.

### 6. Start the application

```bash
php artisan serve
```

Open the local URL shown in the terminal, usually:

`http://127.0.0.1:8000`

## Test Accounts

The seeder assigns the following default password to newly created sample accounts:

`StudyNestDemo2026!`

Sample accounts include:

| Role | Email |
|---|---|
| Instructor | sarah.instructor@example.com |
| Instructor | usman.instructor@example.com |
| Student | ahmed.student@example.com |
| Student | ayesha.student@example.com |
| Student | bilal.student@example.com |
| Student | fatima.student@example.com |
| Student | hamza.student@example.com |
| Student | zainab.student@example.com |
| Admin | admin@studynest.test |

**Important:** The password is assigned when a seeded account is first created. Running the seeder again does not reset existing users' passwords. Confirm that the admin account exists and that each account's credentials work in your local database.

These accounts are for development and testing only. Do not use the sample credentials in production.

## Authentication and Security

StudyNest uses Laravel authentication to manage user registration, login, logout, and sessions.

Passwords are hashed rather than stored as plain text. Protected routes require authentication, and custom role middleware checks whether a user is allowed to access a role-specific page.

Login rate limiting helps restrict repeated failed attempts. Further details about the implementation and testing are available in `docs/AUTH.md`.

## Documentation

- `docs/ARCHITECTURE.md` — Database design, request flow, project structure, and design decisions.
- `docs/AUTH.md` — Authentication, session management, role authorization, and login rate limiting.

## Current Status

The project currently includes the main database structure, seeded learning data, a course catalog, authentication, and role-based access control.

I'm continuing to develop the application step by step, with further work planned for course management, API endpoints, enrollment functionality, and student learning progress.

## Author

**Ali Mustafa**

GitHub: [alimustafa-dev99](https://github.com/alimustafa-dev99)
