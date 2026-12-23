<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudyNestSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Demo users
        |--------------------------------------------------------------------------
        */

        $users = [
            [
                'name' => 'Sarah Ahmed',
                'email' => 'sarah.instructor@example.com',
                'role' => 'instructor',
            ],
            [
                'name' => 'Usman Ali',
                'email' => 'usman.instructor@example.com',
                'role' => 'instructor',
            ],
            [
                'name' => 'Ahmed Khan',
                'email' => 'ahmed.student@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Ayesha Malik',
                'email' => 'ayesha.student@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Bilal Hussain',
                'email' => 'bilal.student@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Fatima Noor',
                'email' => 'fatima.student@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Hamza Raza',
                'email' => 'hamza.student@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Zainab Shah',
                'email' => 'zainab.student@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'StudyNest Admin',
                'email' => 'admin@studynest.test',
                'role' => 'admin',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            $isNewUser = ! $user->exists;

            $user->name = $data['name'];
            $user->role = $data['role'];

            if ($isNewUser) {
                $user->password = 'StudyNestDemo2026!';
            }

            $user->save();
        }

        $sarah = User::where(
            'email',
            'sarah.instructor@example.com'
        )->firstOrFail();

        $usman = User::where(
            'email',
            'usman.instructor@example.com'
        )->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | 2. Courses
        |--------------------------------------------------------------------------
        |
        | Both instructors have published courses.
        | The draft course helps test publication permissions and visibility.
        |
        */

        $courseData = [
            [
                'title' => 'PHP Fundamentals',
                'slug' => 'php_fundamentals',
                'description' => 'Learn PHP variables, loops, functions and object-oriented programming.',
                'category' => 'Programming',
                'level' => 'Beginner',
                'price' => 0,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'Laravel Web Development',
                'slug' => 'laravel-web-development',
                'description' => 'Learn Laravel routing, controllers, Blade, Eloquent ORM and application structure.',
                'category' => 'Web Development',
                'level' => 'Intermediate',
                'price' => 1500,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'Python for Beginners',
                'slug' => 'python-for-beginners',
                'description' => 'Learn Python syntax, data types, conditions, loops and functions.',
                'category' => 'Programming',
                'level' => 'Beginner',
                'price' => 0,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'SQL and Database Design',
                'slug' => 'sql-database-design',
                'description' => 'Understand relational databases, SQL queries and table relationships.',
                'category' => 'Databases',
                'level' => 'Beginner',
                'price' => 1000,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'HTML and CSS Essentials',
                'slug' => 'html-css-essentials',
                'description' => 'Build structured web pages and style responsive layouts.',
                'category' => 'Web Development',
                'level' => 'Beginner',
                'price' => 500,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'Git and GitHub Basics',
                'slug' => 'git-github-basics',
                'description' => 'Learn version control, commits, branches and GitHub repositories.',
                'category' => 'Developer Tools',
                'level' => 'Beginner',
                'price' => 0,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'API Design Fundamentals',
                'slug' => 'api-design-fundamentals',
                'description' => 'Learn HTTP methods, REST API design, status codes and request validation.',
                'category' => 'Web Development',
                'level' => 'Intermediate',
                'price' => 800,
                'instructor_id' => $usman->id,
                'is_published' => false,
            ],
        ];

        foreach ($courseData as $data) {
            Course::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Lessons
        |--------------------------------------------------------------------------
        |
        | The unpublished lesson helps test lesson visibility.
        | Existing lessons are updated by course and order.
        |
        */

        $lessonData = [
            'php_fundamentals' => [
                [
                    'title' => 'PHP Introduction',
                    'content' => 'Understand PHP, its purpose and how it runs on a web server.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Variables and Data Types',
                    'content' => 'Learn PHP variables, strings, integers, booleans and arrays.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Conditions, Loops and Functions',
                    'content' => 'Practice conditional statements, loops and reusable functions.',
                    'is_published' => true,
                ],
            ],

            'laravel-web-development' => [
                [
                    'title' => 'Laravel Project Structure',
                    'content' => 'Explore the main directories and files of a Laravel application.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Routes and Controllers',
                    'content' => 'Learn how routes connect HTTP requests to controller methods.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Blade and Eloquent Basics',
                    'content' => 'Understand Blade templates and basic Eloquent ORM operations.',
                    'is_published' => false,
                ],
            ],

            'python-for-beginners' => [
                [
                    'title' => 'Python Setup and Syntax',
                    'content' => 'Set up Python and understand its basic syntax.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Variables and Data Types',
                    'content' => 'Explore Python variables, strings, numbers and collections.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Conditions and Loops',
                    'content' => 'Use if statements and loops to control program execution.',
                    'is_published' => true,
                ],
            ],

            'sql-database-design' => [
                [
                    'title' => 'Introduction to Relational Databases',
                    'content' => 'Learn tables, records, columns and relational database concepts.',
                    'is_published' => true,
                ],
                [
                    'title' => 'SQL Queries and Filtering',
                    'content' => 'Retrieve and filter records using SQL queries.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Tables and Relationships',
                    'content' => 'Understand primary keys, foreign keys and table relationships.',
                    'is_published' => true,
                ],
            ],

            'html-css-essentials' => [
                [
                    'title' => 'HTML Page Structure',
                    'content' => 'Build web page structure with semantic HTML elements.',
                    'is_published' => true,
                ],
                [
                    'title' => 'CSS Selectors and Properties',
                    'content' => 'Style elements using CSS selectors and common properties.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Responsive Web Layouts',
                    'content' => 'Create layouts that adapt to different screen sizes.',
                    'is_published' => true,
                ],
            ],

            'git-github-basics' => [
                [
                    'title' => 'Introduction to Git',
                    'content' => 'Understand version control and initialize a Git repository.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Commits and Branches',
                    'content' => 'Track changes and work with branches and commits.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Working with GitHub',
                    'content' => 'Push code to GitHub and collaborate using remote repositories.',
                    'is_published' => true,
                ],
            ],

            'api-design-fundamentals' => [
                [
                    'title' => 'Introduction to REST APIs',
                    'content' => 'Understand resources, endpoints and REST API fundamentals.',
                    'is_published' => true,
                ],
                [
                    'title' => 'HTTP Methods and Status Codes',
                    'content' => 'Learn HTTP methods and common response status codes.',
                    'is_published' => true,
                ],
                [
                    'title' => 'Request Validation and Errors',
                    'content' => 'Understand validation rules and structured API errors.',
                    'is_published' => false,
                ],
            ],
        ];

        foreach ($lessonData as $slug => $lessons) {
            $course = Course::where('slug', $slug)->firstOrFail();

            foreach ($lessons as $index => $lessonDataItem) {
                Lesson::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'order' => $index + 1,
                    ],
                    [
                        'title' => $lessonDataItem['title'],
                        'content' => $lessonDataItem['content'],
                        'video_url' => null,
                        'is_published' => $lessonDataItem['is_published'],
                    ]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Student enrollments
        |--------------------------------------------------------------------------
        |
        | All demo enrollments point to published courses.
        |
        */

        $enrollmentData = [
            ['ahmed.student@example.com', 'php_fundamentals', 40],
            ['ahmed.student@example.com', 'laravel-web-development', 15],
            ['ayesha.student@example.com', 'python-for-beginners', 70],
            ['ayesha.student@example.com', 'git-github-basics', 100],
            ['bilal.student@example.com', 'html-css-essentials', 25],
            ['bilal.student@example.com', 'php_fundamentals', 60],
            ['fatima.student@example.com', 'sql-database-design', 50],
            ['hamza.student@example.com', 'laravel-web-development', 10],
            ['zainab.student@example.com', 'python-for-beginners', 85],
            ['zainab.student@example.com', 'html-css-essentials', 0],
        ];

        foreach ($enrollmentData as [$email, $slug, $progress]) {
            $student = User::where('email', $email)->firstOrFail();
            $course = Course::where('slug', $slug)->firstOrFail();

            $enrollment = Enrollment::firstOrNew([
                'student_id' => $student->id,
                'course_id' => $course->id,
            ]);

            if (! $enrollment->exists) {
                $enrollment->enrolled_at = now();
            }

            $enrollment->progress = $progress;
            $enrollment->save();
        }
    }
}
