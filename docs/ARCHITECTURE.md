# StudyNest — Architecture Overview

## 1. Product Overview

StudyNest is a web-based learning platform where students can browse courses and enroll in the ones they are interested in. Instructors can be assigned to courses and provide learning materials through lessons. Each course can contain multiple lessons arranged in order. Students will also be able to track their progress in enrolled courses.

The platform will have three user roles: student, instructor, and admin. Information about users, courses, lessons, and enrollments will be stored in a MySQL database. The project will start with a basic course catalog, with authentication and other learning features added as development continues.

## 2. Technology Stack

- **PHP:** The programming language used to build the backend.
- **Laravel:** Handles routes, controllers, validation, database operations, and page responses.
- **MySQL:** Stores the application's users, courses, lessons, and enrollments.
- **Eloquent ORM:** Allows the application to work with database records through PHP models and relationships.
- **Blade:** Used to display dynamic content in HTML pages.
- **HTML and CSS:** Used to build and style the pages.
- **Git and GitHub:** Used to track changes and manage the project's source code.
- **Laravel Pint:** Helps keep PHP code formatting consistent.

## 3. Application Request Flow

StudyNest will use Laravel to generate pages on the server rather than using a separate frontend application.

When someone opens a page, Laravel checks the URL and sends the request to the appropriate route. The route can call a controller, which gets the required data through Eloquent models. The models retrieve records from MySQL, and the controller passes the data to a Blade view. Blade then generates the HTML that the browser displays.

**Request flow:**

Browser → Route → Controller → Model → MySQL → Blade View → Browser

For the initial course catalog, the course information will come from the database instead of being written directly into the page.

## 4. Database Design

The initial database will contain four main entities:

- **User:** Stores each user's name, email, password hash, and role.
- **Course:** Stores the title, slug, description, category, level, price, and instructor.
- **Lesson:** Stores the lesson title, content or placeholder video URL, order, and related course.
- **Enrollment:** Connects a student to a course and stores the enrollment date and progress percentage.

One instructor can have multiple courses, and each course can contain multiple lessons. Students can enroll in several courses, while each course can have multiple enrolled students.

Foreign keys will connect related records. Unique constraints will prevent duplicate emails, duplicate course slugs, and multiple enrollments by the same student in the same course. Indexes will help with frequently used lookups.

## 5. Folder Organization

The project will follow Laravel's existing folder structure so the code stays organized as more features are added.

- `app/Models/` — Models representing users, courses, lessons, and enrollments.
- `app/Http/Controllers/` — Code that handles requests and prepares data for pages.
- `database/migrations/` — Files that define changes to the database structure.
- `database/seeders/` — Sample data used to test the application.
- `resources/views/` — Blade templates for the website's pages.
- `resources/css/` — Styles for the user interface.
- `routes/web.php` — Routes for the website.
- `docs/` — Project documentation.
- `tests/` — Automated tests for checking important functionality.

I will use Laravel's standard structure rather than creating unnecessary folders or putting all the application logic in one place.

## 6. Security and Configuration

The `.env` file will contain local configuration, such as database credentials, and will not be committed to GitHub. The `.env.example` file will show the configuration variables needed to run the project without exposing private credentials.

Passwords will be stored as hashes rather than plain text. Authentication, protected pages, and role-based permissions will be added as the relevant features are developed. User input will also be validated on the server before data is saved.


## 7. Design Decisions

- **Separate models:** Users, courses, lessons, and enrollments have separate models so each type of data has a clear responsibility.
- **Instructor relationship:** Each course references a user through `instructor_id`, allowing one instructor to teach multiple courses.
- **Enrollment table:** Enrollments connect students and courses while storing progress and enrollment dates.
- **Unique constraints:** Unique email addresses and course slugs prevent duplicate identifiers. A unique student-course combination prevents duplicate enrollments.
- **Lesson ordering:** Each lesson has an order number so lessons can be displayed in the intended sequence within a course.
- **Server-rendered homepage:** Laravel and Blade render course information from MySQL without requiring a separate frontend framework or API.
- **Sample data:** Seeders provide fictional users, courses, lessons, and enrollments to make the application easier to test.
