# StudyNest

StudyNest is a web-based learning platform built with Laravel and MySQL. It allows students to explore published courses while instructors manage their courses and lessons through a role-based interface. The project also includes a REST API for course and lesson management with authorization and ownership checks.

This project is part of my full-stack development journey, focusing on backend architecture, authentication, database relationships, API development, and access control.

## Features

### Course Management
- Browse published courses from the database.
- View course details, including description, category, level, price, and instructor.
- Create and edit courses through the instructor interface.
- Publish and unpublish courses.
- Restrict instructors to managing their own courses.
- Allow administrators to manage courses according to their permissions.
- Validate course data before saving changes.

### Lesson Management
- Create, edit, and delete lessons.
- Organize lessons by their display order.
- Publish and unpublish lessons.
- Apply authorization checks to lesson management.
- Control the visibility of unpublished lessons.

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
- Separate tables for users, courses, lessons, and enrollments.
- Eloquent ORM relationships between application models.
- Database migrations and sample data seeders.
- Sample instructor, student, and administrator accounts for local testing.

### User Interface
- Responsive course catalog and course detail pages.
- Role-specific dashboards.
- Instructor course management interface.
- Lesson management interface.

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

Create your local environment file:

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the database

Create a MySQL database named `studynest`, then configure the database settings in your `.env` file:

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

The seeder creates sample users, courses, lessons, and enrollments.

Run the seeder against an existing database only after reviewing its behavior. Existing sample accounts may retain their previous passwords.

### 6. Start the application

```bash
php artisan serve
```

Open the local URL displayed in your terminal, usually:

`http://127.0.0.1:8000`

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

**Important:** These are sample credentials for local development and testing. The password is assigned when an account is first created; rerunning the seeder does not necessarily reset existing passwords. Verify the credentials against your local database.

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

StudyNest includes a database-backed course catalog, authentication, role-based access control, instructor course and lesson management, publication controls, and REST API endpoints for course and lesson operations.

The project is being developed incrementally, with an emphasis on understanding backend implementation, enforcing authorization rules, validating requests, and documenting the application.

## Author

**Ali Mustafa**

- GitHub: [alimustafa-dev99](https://github.com/alimustafa-dev99)
- LinkedIn: [Ali Mustafa Samo](https://www.linkedin.com/in/ali-mustafa-samo/)
