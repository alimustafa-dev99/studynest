# StudyNest Authentication and Authorization

## 1. Introduction

This document explains how authentication and authorization work in StudyNest. I have implemented registration, login, logout, session handling, and role-based access control using Laravel.

StudyNest has three user roles:

- Student
- Instructor
- Admin

Each role has access to different pages, and users cannot access pages that are restricted to another role.

## 2. Registration and Password Security

Users can create an account by entering their name, email, and password.

I added validation to make sure that:
- The name is required.
- The email is valid and has not already been registered.
- The password contains at least 8 characters.

Passwords are hashed before being stored in the database. I used Laravel's built-in password hashing support through the User model, so passwords are not stored as plain text.

Newly registered users are assigned the student role by default.

## 3. Login, Logout, and Sessions

Users can log in with their email and password. If the credentials are incorrect, the application displays a general error message:

`Invalid email or password`

This avoids telling someone whether a particular email address exists in the system.

After a successful login, Laravel regenerates the session ID. When a user logs out, the session is invalidated and the CSRF token is regenerated.

I also tested that logged-in users can refresh protected pages without being logged out and that unauthenticated users cannot access the dashboard directly.

## 4. Role-Based Access Control

I created custom middleware to check the role of the currently logged-in user. The middleware is registered in `bootstrap/app.php` and used on the relevant routes.

The role-specific pages are:

| Role | Route |
|---|---|
| Student | `/my-learning` |
| Instructor | `/instructor/courses` |
| Admin | `/admin` |

The application checks the user's role on the server before allowing access. This means that changing the URL manually does not give a user permission to open another role's page.

I tested the role restrictions to make sure users with the wrong role receive a forbidden response.

## 5. Login Rate Limiting

I added login rate limiting to reduce repeated login attempts with incorrect credentials.

The current settings are:

- Maximum failed attempts: 5
- Lockout period: 15 minutes
- Rate-limit key: normalized email address and request IP
- Successful login: clears the failed-attempt counter

When the limit is reached, the application displays a message asking the user to try again after the remaining waiting time.

The rate limiter uses Laravel's configured cache store. Its actual storage behavior depends on the cache configuration of the application.

One limitation is that rate limiting based on an email address and IP address is not enough to stop every possible attack. A production application could use additional monitoring and security measures.

## 6. Test Accounts

I added test users through the `StudyNestSeeder` so that I could test different roles without creating every account manually.

The default password assigned to newly created seeded accounts is:

`StudyNestDemo2026!`

| Role | Name | Email |
|---|---|---|
| Instructor | Sarah Ahmed | sarah.instructor@example.com |
| Instructor | Usman Ali | usman.instructor@example.com |
| Student | Ahmed Khan | ahmed.student@example.com |
| Student | Ayesha Malik | ayesha.student@example.com |
| Student | Bilal Hussain | bilal.student@example.com |
| Student | Fatima Noor | fatima.student@example.com |
| Student | Hamza Raza | hamza.student@example.com |
| Student | Zainab Shah | zainab.student@example.com |
| Admin | StudyNest Admin | admin@studynest.test |

The seeder only assigns the default password when it creates a new user. If an account already exists, running the seeder again does not automatically reset its password.

These accounts are intended for local development and testing. They should not be used in a production environment.

## 7. Testing

I tested the main authentication and authorization features during development, including:

- Registering an account with valid details.
- Checking validation errors for invalid registration details.
- Preventing duplicate email registrations.
- Logging in with correct and incorrect credentials.
- Checking that passwords are hashed in the database.
- Keeping the session active after refreshing a protected page.
- Logging out and checking access to protected routes.
- Checking access restrictions for student, instructor, and admin roles.
- Testing the login attempt limit and lockout period.
- Testing the seeded accounts and their role-specific access.


