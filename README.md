# StudyNest

StudyNest is a web-based learning platform built with **Laravel and MySQL**. Students can explore published courses, enroll in courses, access lessons, and track their learning progress. Instructors can manage their own courses and lessons through a role-based interface, while administrators have access to administrative functionality.

The project also includes a REST API for course and lesson management, with request validation, authentication, authorization, and course ownership checks.

StudyNest is part of my full-stack development journey, focusing on backend architecture, authentication, database relationships, REST API development, access control, and building complete web application features.

## Features

### Course Catalog and Management

- Browse published courses from the database.
- View course descriptions, categories, levels, prices, and instructor information.
- Create, edit, and delete courses through the instructor interface.
- Publish and unpublish courses.
- Restrict instructors to managing their own courses.
- Apply server-side validation and authorization checks.
- Allow administrators to manage courses according to their permissions.

### Lesson Management

- Create, edit, and delete lessons.
- Organize lessons using their display order.
- Publish and unpublish lessons.
- Manage lesson visibility according to publication status and user permissions.
- Provide previous and next lesson navigation.
- Allow instructors to preview lessons belonging to their own courses.

### Student Enrollment

- Allow authenticated students to enroll in published courses.
- Persist enrollments in the database.
- Prevent duplicate enrollments through application logic and a database-level unique constraint.
- Support enrollment in free and paid courses without collecting payment details.
- Provide a Continue Learning flow for enrolled students.

### Student Dashboard and Learning Progress

- Display enrolled courses in the My Learning dashboard.
- Show course information, including instructor and category.
- Calculate course progress using completed lessons divided by published lessons.
- Display progress percentages and visual progress bars.
- Track lesson completion for individual students.
- Allow students to mark lessons complete or incomplete.
- Update progress when lesson completion changes.
- Direct students to their next incomplete lesson.
- Support reviewing lessons after completing a course.
- Display dashboard statistics based on stored enrollment and completion data.
- Provide an empty state with a Browse Courses call to action for students without enrollments.

### Lesson Player and Content Protection

- Display lesson titles and text content on a dedicated lesson page.
- Provide a styled video placeholder for future video integration.
- Support previous and next lesson navigation.
- Protect lesson content using server-side enrollment and authorization checks.
- Prevent non-enrolled students from accessing protected lesson content through direct URLs.
- Allow instructors to preview their own course content according to their permissions.

### Authentication and Authorization

- User registration, login, and logout.
- Secure password hashing using Laravel.
- Session management and protected routes.
- Role-based access for students, instructors, and administrators.
- Login rate limiting.
- Server-side authorization and course ownership checks.

### REST API

- List published courses.
- Retrieve course details by slug.
- Create, update, and delete courses.
- Publish and unpublish courses.
- Retrieve and manage course lessons.
- Reorder lessons.
- Validate incoming requests and return JSON responses.
- Apply authentication, role permissions, and resource ownership checks to protected operations.

See [`docs/API.md`](docs/API.md) for endpoint documentation, request examples, response formats, and access requirements.

### Database

- Separate tables for users, courses, lessons, enrollments, and lesson completions.
- Eloquent ORM relationships between application models.
- Database migrations and sample data seeders.
- Unique constraints to prevent duplicate enrollments and lesson completions.
- Sample instructor, student, and administrator accounts for local testing.

### User Interface

- Course catalog and course detail pages.
- Student dashboard with enrollment cards and progress indicators.
- Dedicated lesson player with completion controls and navigation.
- Instructor course and lesson management interfaces.
- Role-specific dashboards.
- Empty states and action feedback.
- Responsive layouts for the learning experience.

## Technologies Used

- **PHP** — Backend programming language.
- **Laravel** — Web application framework and REST API.
- **MySQL** — Relational database.
- **Eloquent ORM** — Database queries and model relationships.
- **Blade** — Server-rendered templates.
- **HTML, CSS, and JavaScript** — Frontend interface and interactivity.
- **Laravel Sanctum** — API authentication infrastructure.
- **Git and GitHub** — Version control.
- **Laravel Pint** — PHP code formatting.

## Project Structure

```text
StudyNest/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
│   └── app.php
├── database/
│   ├── migrations/
│   └── seeders/
├── docs/
│   ├── API.md
│   ├── ARCHITECTURE.md
│   └── AUTH.md
├── public/
│   └── css/
├── resources/
│   └── views/
├── routes/
│   ├── api.php
│   └── web.php
├── .env.example
└── README.md
```

## Getting Started

### Requirements

Install the following tools:

- PHP
- Composer
- MySQL
- Git

### 1. Clone the repository

```bash
git clone https://github.com/alimustafa-dev99/studynest.git
cd studynest
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

Create your local environment file.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the database

Create a MySQL database named `studynest`, then configure your local `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=studynest
DB_USERNAME=root
DB_PASSWORD=
```

Use the database credentials configured on your own computer.

### 5. Run migrations and seed sample data

```bash
php artisan migrate
php artisan db:seed --class=StudyNestSeeder
```

The seeder creates sample users, courses, lessons, and enrollments. Review the seeder before running it against an existing database. Existing sample accounts may retain their previous passwords.

### 6. Start the application

```bash
php artisan serve
```

Open the local URL displayed in your terminal, usually:

http://127.0.0.1:8000

## Test Accounts

The seeder uses the following default password when creating new sample accounts:

`StudyNestDemo2026!`

| Role | Email |
|---|---|
| Instructor | `sarah.instructor@example.com` |
| Instructor | `usman.instructor@example.com` |
| Student | `ahmed.student@example.com` |
| Student | `ayesha.student@example.com` |
| Student | `bilal.student@example.com` |
| Student | `fatima.student@example.com` |
| Student | `hamza.student@example.com` |
| Student | `zainab.student@example.com` |
| Admin | `admin@studynest.test` |

**Important:** These credentials are intended for local development and testing. The password is assigned when an account is created; rerunning the seeder does not necessarily reset existing passwords. Verify the credentials against your local database.

Do not use these sample credentials in production.

## API Documentation

The API documentation is available at [`docs/API.md`](docs/API.md).

It covers:

- Available endpoints and HTTP methods.
- Request parameters and JSON payloads.
- Authentication and authorization requirements.
- Course and lesson management.
- Course ownership rules.
- Example requests and responses.
- Expected HTTP status codes.

Protected endpoints require the authentication mechanism implemented by the application. Refer to the API documentation for the requirements of each endpoint.

## Additional Documentation

- [`docs/API.md`](docs/API.md) — API endpoints, request examples, authentication, and response formats.
- [`docs/AUTH.md`](docs/AUTH.md) — Authentication, session management, role authorization, and login rate limiting.
- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) — Application structure, database design, request flow, and design decisions.

## Current Status

StudyNest includes:

- A database-backed course catalog and course management system.
- Authentication and role-based authorization.
- Instructor course and lesson management.
- Course and lesson publication controls.
- REST API endpoints for course and lesson operations.
- Persistent student enrollment with duplicate prevention.
- A student dashboard with course progress and summary statistics.
- A lesson player with navigation and completion tracking.
- Server-side protection for enrolled-course lesson content.

The project is being developed incrementally, with an emphasis on understanding backend implementation, enforcing authorization rules, validating requests, and documenting the application.

## Author

**Ali Mustafa**

- GitHub: [alimustafa-dev99](https://github.com/alimustafa-dev99)
- LinkedIn: [Ali Mustafa Samo](https://www.linkedin.com/in/ali-mustafa-samo/)
