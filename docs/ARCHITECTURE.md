# StudyNest — Architecture Overview

## 1. Product Overview

StudyNest is a web-based learning platform built with Laravel. Students can browse available courses, and instructors are associated with courses and their learning materials. Each course can contain multiple lessons arranged in order, while enrollments store the relationship between students and courses.

The application has three user roles: student, instructor, and admin. Each role has different access permissions. Authentication and role-based access control have been implemented, while features such as complete course management, enrollment management, and learning progress tracking can be developed further.

The application uses MySQL to store users, courses, lessons, and enrollments. Seeders provide sample data for development and testing.

## 2. Technology Stack

- **PHP:** The programming language used for the backend.
- **Laravel:** Handles routing, controllers, validation, authentication, middleware, and database operations.
- **MySQL:** Stores application data, including users, courses, lessons, and enrollments.
- **Eloquent ORM:** Allows database records to be accessed and managed through models and relationships.
- **Blade:** Used to generate dynamic HTML pages on the server.
- **HTML, CSS, and JavaScript:** Used to build and style the user interface and implement small interactive features.
- **Git and GitHub:** Used to track code changes and manage the project repository.
- **Laravel Pint:** Used to maintain consistent PHP code formatting.

## 3. Application Request Flow

StudyNest uses Laravel's server-side rendering approach rather than a separate frontend framework.

When a user opens a page, Laravel receives the request and matches it to a route. Depending on the route, the request may be handled by a controller or a route closure. The application retrieves the required data through Eloquent models or database queries and passes it to a Blade view. Blade generates the HTML returned to the browser.

For protected pages, authentication middleware checks whether the user is logged in. Role middleware checks whether the user has permission to access a role-specific route.

**Request flow:**

Browser → Route → Middleware (when required) → Controller or Route Closure → Model/Database → Blade View → Browser

This structure keeps request handling, database operations, and page presentation organized.

## 4. Database Design

The application uses four main data entities, supported by Laravel migrations and models.

- **User:** Stores the user's name, unique email address, password hash, and role.
- **Course:** Stores the course title, unique slug, description, category, level, price, and instructor reference.
- **Lesson:** Stores lesson content, title, optional video URL, ordering information, and its related course.
- **Enrollment:** Connects students to courses and stores enrollment information and learning progress.

The main relationships are:

- One instructor can be associated with multiple courses.
- One course can contain multiple lessons.
- Students can enroll in multiple courses.
- A course can have multiple enrolled students.
- Each enrollment connects a student to a course.

Foreign keys maintain relationships between the tables. Unique constraints help prevent duplicate emails, course slugs, and enrollments for the same student and course.

The database structure is created through migrations, while seeders provide sample users, courses, lessons, and enrollments for testing.

## 5. Folder Organization

The project follows Laravel's standard directory structure.

- `app/Models/` — Contains the User, Course, Lesson, and Enrollment models.
- `app/Http/Controllers/` — Contains controllers responsible for handling application requests.
- `app/Http/Middleware/` — Contains custom middleware, including role-based access checks.
- `database/migrations/` — Defines the database tables and schema changes.
- `database/seeders/` — Provides sample data for development and testing.
- `resources/views/` — Contains Blade templates for the application pages.
- `public/css/` — Contains stylesheets served to the browser.
- `routes/web.php` — Defines the website's routes.
- `bootstrap/app.php` — Contains Laravel application configuration, including the custom middleware alias.
- `docs/` — Contains project documentation.
- `tests/` — Contains automated tests for application functionality.

Using the existing Laravel structure keeps related code in appropriate locations and makes the application easier to maintain.

## 6. Security and Configuration

Authentication and role-based authorization are implemented in StudyNest.

Users can register and log in, and passwords are hashed before being stored in the database. The User model uses Laravel's built-in password hashing support.

The dashboard and other protected pages use authentication middleware. Custom role middleware restricts student, instructor, and admin routes according to the logged-in user's role. Login attempts are also rate-limited to reduce repeated attempts with incorrect credentials.

The `.env` file contains local configuration, including database credentials, and should not be committed to GitHub. The `.env.example` file provides the configuration template needed to set up the application.

User input is validated on the server before being processed. Additional production security measures, such as email verification and password recovery, can be added in future development.

## 7. Design Decisions

- **Separate models:** Users, courses, lessons, and enrollments each have their own model to keep data responsibilities clear.
- **Instructor relationship:** Courses reference their instructors through `instructor_id`, allowing courses to be associated with their owners.
- **Enrollment table:** A separate table connects students and courses and stores enrollment-related information.
- **Unique constraints:** Unique emails and course slugs prevent duplicate identifiers, while the student-course constraint prevents duplicate enrollments.
- **Lesson ordering:** Each lesson has an order value so lessons can be arranged within a course.
- **Server-rendered pages:** Blade and Laravel handle page rendering without requiring a separate frontend framework.
- **Role middleware:** Access restrictions are enforced on the server instead of relying only on which links are displayed to a user.
- **Seeded data:** Sample records make it easier to test the application's database structure, user roles, and authentication.
- **Standard Laravel structure:** The project uses Laravel's existing conventions rather than introducing unnecessary folders or additional frameworks.

## 8. Future Development

The current project provides a foundation for a learning platform with authentication, role-based access control, and a relational database.

Further development can include a course API, instructor course management, enrollment management, lesson access, and student progress tracking. These features can build on the existing models, relationships, and authorization structure without requiring a complete redesign of the application.