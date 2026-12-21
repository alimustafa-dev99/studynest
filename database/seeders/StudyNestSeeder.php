<?php

namespace Database\Seeders;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\Course;

class StudyNestSeeder extends Seeder
{
    
public function run(): void
{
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

    foreach ($users as $userData) {
        $user = User::firstOrNew([
            'email' => $userData['email'],
        ]);

        $user->name = $userData['name'];
        $user->role = $userData['role'];

        if (! $user->exists) {
            $user->password = 'StudyNestDemo2026!';
        }

        $user->save();
    }


    $sarah = User::where('email', 'sarah.instructor@example.com')->firstOrFail();
    $usman = User::where('email', 'usman.instructor@example.com')->firstOrFail();

    $courseData = [
        [
            'title' => 'PHP Fundamentals',
            'slug' => 'php_fundamentals',
            'description' => 'Learn PHP variables, loops, functions and object-oriented programming.',
            'category' => 'Programming',
            'level' => 'Beginner',
            'price' => 0,
            'instructor_id' => $sarah->id,
        ],
        [
            'title' => 'Laravel Web Development',
            'slug' => 'laravel-web-development',
            'description' => 'Learn Laravel routing, controllers, Blade and Eloquent ORM.',
            'category' => 'Web Development',
            'level' => 'Intermediate',
            'price' => 1500,
            'instructor_id' => $sarah->id,
        ],
        [
            'title' => 'Python for Beginners',
            'slug' => 'python-for-beginners',
            'description' => 'Learn Python syntax, data types, conditions and loops.',
            'category' => 'Programming',
            'level' => 'Beginner',
            'price' => 0,
            'instructor_id' => $usman->id,
        ],
        [
            'title' => 'SQL and Database Design',
            'slug' => 'sql-database-design',
            'description' => 'Understand relational databases, SQL queries and table relationships.',
            'category' => 'Databases',
            'level' => 'Beginner',
            'price' => 1000,
            'instructor_id' => $sarah->id,
        ],
        [
            'title' => 'HTML and CSS Essentials',
            'slug' => 'html-css-essentials',
            'description' => 'Build structured web pages and style responsive layouts.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => 500,
            'instructor_id' => $usman->id,
        ],
        [
            'title' => 'Git and GitHub Basics',
            'slug' => 'git-github-basics',
            'description' => 'Learn version control, commits, branches and GitHub repositories.',
            'category' => 'Developer Tools',
            'level' => 'Beginner',
            'price' => 0,
            'instructor_id' => $usman->id,
        ],
    ];

    foreach ($courseData as $data) {
        Course::updateOrCreate(
            ['slug' => $data['slug']],
            $data
        );
    }


    $lessonData = [
        'php_fundamentals' => [
            'PHP Introduction',
            'Variables and Data Types',
            'Conditions, Loops and Functions',
        ],
        'laravel-web-development' => [
            'Laravel Project Structure',
            'Routes and Controllers',
            'Blade and Eloquent Basics',
        ],
        'python-for-beginners' => [
            'Python Setup and Syntax',
            'Variables and Data Types',
            'Conditions and Loops',
        ],
        'sql-database-design' => [
            'Introduction to Relational Databases',
            'SQL Queries and Filtering',
            'Tables and Relationships',
        ],
        'html-css-essentials' => [
            'HTML Page Structure',
            'CSS Selectors and Properties',
            'Responsive Web Layouts',
        ],
        'git-github-basics' => [
            'Introduction to Git',
            'Commits and Branches',
            'Working with GitHub',
        ],
    ];

    foreach ($lessonData as $slug => $titles) {
        $course = Course::where('slug', $slug)->firstOrFail();

        foreach ($titles as $index => $title) {
            Lesson::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'order' => $index + 1,
                ],
                [
                    'title' => $title,
                    'content' => 'This lesson covers ' . strtolower($title) . '.',
                    'video_url' => null,
                ]
            );
        }
    }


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

        Enrollment::updateOrCreate(
            [
                'student_id' => $student->id,
                'course_id' => $course->id,
            ],
            [
                'enrolled_at' => now(),
                'progress' => $progress,
            ]
        );
    }





}

}
