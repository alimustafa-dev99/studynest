# StudyNest API Documentation

## 1. Overview

StudyNest is a course management and learning platform built with Laravel. Its REST API supports course management, lesson management, publication controls, and public course discovery.

### Base URL

Local development:

```text
http://127.0.0.1:8000/api
```

### Technologies

- Laravel
- PHP
- MySQL
- Laravel Sanctum
- JSON over HTTP

### Request and response format

Requests containing data should use:

```http
Content-Type: application/json
Accept: application/json
```

Successful responses return JSON unless otherwise specified.

## 2. Authentication

Public endpoints can be accessed without authentication. Protected endpoints require a valid Laravel Sanctum token.

Include the token in the request header:

```http
Authorization: Bearer YOUR_SANCTUM_TOKEN
```

Example:

```http
GET /api/user
Authorization: Bearer YOUR_SANCTUM_TOKEN
Accept: application/json
```

### Roles and permissions

| Role | Permissions |
|---|---|
| Guest | Browse published courses and access publicly available lesson information |
| Student | Browse published courses and access permitted learning resources |
| Instructor | Create and manage courses and lessons they own |
| Admin | Manage courses and lessons across instructors, subject to implemented authorization rules |

Authentication and authorization are different. A valid token identifies the user; authorization determines whether that user may perform the requested operation.

## 3. API endpoints

All paths below are relative to the `/api` base URL.

### 3.1 Authentication and current user

#### Get the authenticated user

```http
GET /user
```

**Authentication:** Required.

Returns the currently authenticated user when the supplied Sanctum token is valid.

Expected status codes:

- `200 OK` — authenticated user returned.
- `401 Unauthorized` — missing or invalid authentication.

### 3.2 Course endpoints

#### List published courses

```http
GET /courses
```

**Authentication:** Not required.

Returns the publicly available published courses.

Example response structure:

```json
{
  "data": [
    {
      "id": 1,
      "title": "PHP Fundamentals",
      "slug": "php_fundamentals",
      "description": "Learn PHP variables, loops, functions and object-oriented programming.",
      "category": "Programming",
      "level": "Beginner",
      "price": 0,
      "instructor_id": 1,
      "is_published": true
    }
  ]
}
```

The example illustrates the course fields; the actual response depends on the controller's serialization.

Expected status code: `200 OK`.

#### Get a course by slug

```http
GET /courses/{slug}
```

**Authentication:** Not required.

Example:

```http
GET /courses/php_fundamentals
```

Returns the requested published course.

Expected status codes:

- `200 OK` — course found and available.
- `404 Not Found` — course does not exist or is not publicly available.

#### Create a course

```http
POST /courses
```

**Authentication:** Required.

**Permission:** Authorized instructors and admins, according to the application's authorization rules.

Example request:

```json
{
  "title": "API Development with Laravel",
  "description": "Learn to build and manage REST APIs with Laravel.",
  "category": "Web Development",
  "level": "Intermediate",
  "price": 1200
}
```

The server should assign the instructor ownership from the authenticated user when creating an instructor-owned course. Clients must not be trusted to choose another instructor's ownership ID.

Validation requirements:

| Field | Requirement |
|---|---|
| `title` | Required; string; 5–100 characters |
| `description` | Required string, subject to the implemented length rules |
| `category` | Required string |
| `level` | Required and restricted to supported levels |
| `price` | Required numeric value; minimum 0 |

The server should generate or validate the course slug and initialize publication state according to the application's rules.

Expected status codes:

- `201 Created` — course created.
- `401 Unauthorized` — missing or invalid token.
- `403 Forbidden` — authenticated user lacks permission.
- `422 Unprocessable Entity` — validation failed.

#### Update a course

```http
PUT /courses/{course}
PATCH /courses/{course}
```

**Authentication:** Required.

**Permission:** The owning instructor or an authorized admin.

Example request:

```json
{
  "title": "Advanced Laravel API Development",
  "description": "Updated course description.",
  "category": "Web Development",
  "level": "Advanced",
  "price": 1500
}
```

`PUT` and `PATCH` both map to the update controller in the current route configuration. Confirm whether the controller supports partial updates before relying on `PATCH` with only some fields.

Expected status codes:

- `200 OK` — update successful.
- `401 Unauthorized` — authentication required.
- `403 Forbidden` — insufficient permissions.
- `404 Not Found` — course not found.
- `422 Unprocessable Entity` — validation failed.

#### Delete a course

```http
DELETE /courses/{course}
```

**Authentication:** Required.

**Permission:** The owning instructor or an authorized admin.

Deletes the specified course, subject to database relationships and deletion rules.

Expected status codes:

- `200 OK` or `204 No Content` — deletion successful, depending on the controller response.
- `401 Unauthorized` — authentication required.
- `403 Forbidden` — insufficient permissions.
- `404 Not Found` — course not found.

#### Publish or unpublish a course

```http
PATCH /courses/{course}/publication
```

**Authentication:** Required.

**Permission:** The owning instructor or an authorized admin.

Example request, if the controller accepts `is_published`:

```json
{
  "is_published": true
}
```

Set `is_published` to `false` to unpublish the course.

Expected status codes:

- `200 OK` — publication state updated.
- `401 Unauthorized` — authentication required.
- `403 Forbidden` — insufficient permissions.
- `404 Not Found` — course not found.
- `422 Unprocessable Entity` — invalid publication data.

Confirm the actual request field in `CourseController::setPublished`.

### 3.3 Lesson endpoints

#### List lessons for a course

```http
GET /courses/{course}/lessons
```

**Authentication:** Not required by the route.

Returns lesson information for the requested course, subject to the controller's visibility rules.

Publicly accessible responses must not expose unpublished lessons or protected lesson content to unauthorized users.

Expected status codes:

- `200 OK` — lesson list returned.
- `404 Not Found` — course not found or unavailable, depending on the implementation.

#### Create a lesson

```http
POST /courses/{course}/lessons
```

**Authentication:** Required.

**Permission:** The owning instructor or an authorized admin.

Example request:

```json
{
  "title": "Introduction to Laravel APIs",
  "content": "Learn the fundamentals of API development.",
  "video_url": null,
  "order": 1
}
```

The server must associate the lesson with the course identified by the route and enforce course ownership.

Expected status codes:

- `201 Created` — lesson created.
- `401 Unauthorized` — authentication required.
- `403 Forbidden` — insufficient permissions.
- `404 Not Found` — course not found.
- `422 Unprocessable Entity` — validation failed.

#### Update a lesson

```http
PATCH /courses/{course}/lessons/{lesson}
```

**Authentication:** Required.

**Permission:** The owning instructor or an authorized admin.

Example request:

```json
{
  "title": "Updated API Introduction",
  "content": "Updated lesson content."
}
```

The lesson must belong to the course specified in the URL, and the user must have permission to manage that course.

Expected status codes:

- `200 OK` — update successful.
- `401 Unauthorized` — authentication required.
- `403 Forbidden` — insufficient permissions.
- `404 Not Found` — course or lesson not found.
- `422 Unprocessable Entity` — validation failed.

#### Reorder lessons

```http
PATCH /courses/{course}/lessons/reorder
```

**Authentication:** Required.

**Permission:** The owning instructor or an authorized admin.

This endpoint changes the ordering of lessons within a course.

The request body must follow the format implemented by `LessonController::reorder`. Verify the accepted field names and structure before using the example below.

Illustrative example only:

```json
{
  "lessons": [
    {
      "id": 2,
      "order": 1
    },
    {
      "id": 1,
      "order": 2
    }
  ]
}
```

The server should validate the submitted lesson IDs and ensure that every lesson being reordered belongs to the specified course.

Expected status codes:

- `200 OK` — reorder successful.
- `401 Unauthorized` — authentication required.
- `403 Forbidden` — insufficient permissions.
- `404 Not Found` — course or lesson not found, depending on implementation.
- `422 Unprocessable Entity` — invalid reorder data.

#### Delete a lesson

```http
DELETE /courses/{course}/lessons/{lesson}
```

**Authentication:** Required.

**Permission:** The owning instructor or an authorized admin.

Deletes the specified lesson if the user is authorized to manage its course.

Expected status codes:

- `200 OK` or `204 No Content` — deletion successful, depending on the controller response.
- `401 Unauthorized` — authentication required.
- `403 Forbidden` — insufficient permissions.
- `404 Not Found` — course or lesson not found.

## 4. HTTP status codes

| Status | Meaning |
|---|---|
| `200 OK` | Request completed successfully |
| `201 Created` | A resource was created |
| `204 No Content` | Request succeeded without a response body |
| `400 Bad Request` | Malformed or otherwise invalid request, if explicitly handled |
| `401 Unauthorized` | Authentication is missing or invalid |
| `403 Forbidden` | Authenticated user lacks permission |
| `404 Not Found` | Requested resource does not exist or is not available |
| `422 Unprocessable Entity` | Request validation failed |
| `500 Internal Server Error` | Unexpected server error |

The API should return the status codes actually appropriate to each operation. Validation failures in Laravel normally use `422` when the request expects JSON; they should not be documented as `400` unless the application explicitly implements that behavior.

## 5. Validation and error responses

Invalid input should return a useful JSON response without exposing stack traces, SQL statements, credentials or internal application details.

An illustrative validation response:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title": [
      "The title field is required."
    ]
  }
}
```

A typical unauthenticated response:

```json
{
  "message": "Unauthenticated."
}
```

A typical forbidden response:

```json
{
  "message": "You are not authorized to perform this action."
}
```

These examples describe the intended response shapes. Confirm the actual messages and keys against the controller and Laravel exception-handling configuration.

## 6. Authorization rules

The application should enforce the following rules on the server:

1. Guests may access only public resources.
2. Students may not create, update, publish or delete courses or lessons.
3. Instructors may manage their own courses and the lessons belonging to those courses.
4. An instructor must not update or delete another instructor's course or lessons.
5. Admins may manage courses across instructors when permitted by the application's authorization logic.
6. Course ownership must be derived from the authenticated user, not blindly trusted from client input.
7. Unpublished courses must not appear in public listings or public course-detail responses.
8. Unpublished lessons and protected lesson content must remain unavailable to users who are not permitted to access them.

A route protected by `auth:sanctum` requires authentication but does not, by itself, enforce these role and ownership rules.

## 7. Example workflow

A typical instructor workflow is:

1. Obtain a valid Sanctum token.
2. Create a course using `POST /courses`.
3. Add lessons using `POST /courses/{course}/lessons`.
4. Update lesson details as required.
5. Reorder lessons using `PATCH /courses/{course}/lessons/reorder`.
6. Publish the course using `PATCH /courses/{course}/publication`.
7. Verify public visibility using `GET /courses` and `GET /courses/{slug}`.
8. Update or delete resources only when authorized.

## 8. Testing recommendations

Before release, verify the following:

- Public listing returns published courses only.
- Published course lookup works by slug.
- Missing or unpublished courses return `404`.
- Valid course creation returns `201`.
- Invalid course and lesson data returns `422`.
- Guests receive `401` on protected write operations.
- Students receive `403` on prohibited write operations.
- Instructors cannot modify resources owned by another instructor.
- Authorized admins can manage courses across instructors.
- Lesson creation, editing, deletion and reordering work correctly.
- Unpublished lesson content is not exposed through public endpoints.
- Unexpected server errors do not reveal stack traces or sensitive details.

## 9. API route summary

| Method | Endpoint | Purpose | Authentication |
|---|---|---|---|
| GET | `/user` | Get authenticated user | Required |
| GET | `/courses` | List courses | Public |
| GET | `/courses/{slug}` | Get course by slug | Public |
| POST | `/courses` | Create course | Required |
| PUT | `/courses/{course}` | Update course | Required |
| PATCH | `/courses/{course}` | Update course | Required |
| DELETE | `/courses/{course}` | Delete course | Required |
| PATCH | `/courses/{course}/publication` | Publish/unpublish course | Required |
| GET | `/courses/{course}/lessons` | List lessons | Public route |
| POST | `/courses/{course}/lessons` | Create lesson | Required |
| PATCH | `/courses/{course}/lessons/{lesson}` | Update lesson | Required |
| PATCH | `/courses/{course}/lessons/reorder` | Reorder lessons | Required |
| DELETE | `/courses/{course}/lessons/{lesson}` | Delete lesson | Required |

---

**Note:** This documentation describes the current route structure and intended API behavior. Request field names, response shapes, validation details and exact status codes should be verified against the implemented controllers before treating every example as an exact contract.



## 3. Course Catalogue Search, Filtering, Sorting and Pagination

This section documents the StudyNest web catalogue. These query parameters apply to the catalogue page, not automatically to the JSON API endpoints under `/api`.

### 3.1 Catalogue query parameters

The catalogue uses HTTP GET query parameters to search and refine published courses.

| Parameter | Description | Example |
|---|---|---|
| `search` | Searches course titles and descriptions without case sensitivity. | `?search=python` |
| `category` | Filters courses by category. | `?category=Programming` |
| `level` | Filters by difficulty level. | `?level=Beginner` |
| `sort` | Determines result ordering. | `?sort=price_asc` |
| `page` | Selects a pagination page. | `?page=2` |

All parameters are optional and can be combined.

### 3.2 Sorting options

| Value | Behavior |
|---|---|
| `newest` | Displays the newest courses first; default ordering. |
| `price_asc` | Sorts by price from lowest to highest. |
| `price_desc` | Sorts by price from highest to lowest. |
| `title_asc` | Sorts course titles alphabetically from A to Z. |

If an unsupported sorting value is provided, the controller falls back to `newest`.

### 3.3 Example catalogue URLs

Assuming the catalogue route is `/`:

- All published courses: `/`
- Search for Python: `/?search=python`
- Filter by category: `/?category=Programming`
- Filter by level: `/?level=Beginner`
- Combine search and filters: `/?search=python&category=Programming&level=Beginner`
- Sort by lowest price: `/?sort=price_asc`
- Sort by highest price: `/?sort=price_desc`
- Sort alphabetically: `/?sort=title_asc`
- View page 2: `/?page=2`
- Combine filters, sorting and pagination: `/?search=python&category=Programming&level=Beginner&sort=price_asc&page=2`

Use category and level values that match the options displayed by the application.

### 3.4 Pagination behavior

- The catalogue displays 9 courses per page.
- The result summary displays the total number of matching courses and the current result range.
- Search, category, level and sorting parameters are preserved when navigating between pages.
- Changing search or filters should reset pagination to page 1.
- Invalid or out-of-range page numbers should be tested against the running application, and the observed behavior should be recorded.

### 3.5 URL synchronization and user experience

The catalogue synchronizes its state with the URL query string.

This allows users to:

- Copy and share a filtered catalogue URL.
- Refresh the page without losing the selected filters.
- Use browser Back and Forward to revisit previous catalogue states.
- Search after a short debounce delay rather than sending a request for every keystroke.
- Clear the search or reset filters to return to a broader catalogue view.

The interface also provides active-filter indicators, a clear-filter action, a helpful empty state and responsive filter controls.

### 3.6 Catalogue verification record

The following edge cases were reported as tested during Day 5:

| Test case | Status |
|---|---|
| Empty search | Tested |
| Search with no matching results | Tested |
| Last pagination page | Tested |
| Invalid or out-of-range page | Tested |
| Combined search, category and level filters | Tested |

Record whether each test passed and document any issues found. URL sharing, refresh, and browser Back/Forward should also be verified if they have not already been tested.

---

