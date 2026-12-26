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
            [
                'title' => 'Object-Oriented PHP',
                'slug' => 'object-oriented-php',
                'description' => 'Learn PHP classes, objects, inheritance, interfaces and encapsulation.',
                'category' => 'Programming',
                'level' => 'Intermediate',
                'price' => 1200,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'Advanced Python Programming',
                'slug' => 'advanced-python-programming',
                'description' => 'Explore Python decorators, generators, advanced functions and clean code patterns.',
                'category' => 'Programming',
                'level' => 'Advanced',
                'price' => 2500,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'JavaScript Essentials',
                'slug' => 'javascript-essentials',
                'description' => 'Learn JavaScript variables, functions, arrays, objects and DOM interaction.',
                'category' => 'Web Development',
                'level' => 'Beginner',
                'price' => 0,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'Building REST APIs with Laravel',
                'slug' => 'building-rest-apis-laravel',
                'description' => 'Build REST APIs with Laravel routing, controllers, validation and JSON responses.',
                'category' => 'Web Development',
                'level' => 'Intermediate',
                'price' => 1800,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'Advanced CSS Layouts',
                'slug' => 'advanced-css-layouts',
                'description' => 'Master CSS Grid, Flexbox, responsive design and reusable layout techniques.',
                'category' => 'Web Development',
                'level' => 'Advanced',
                'price' => 1600,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'MySQL Query Optimization',
                'slug' => 'mysql-query-optimization',
                'description' => 'Improve SQL query performance using indexes, query plans and efficient joins.',
                'category' => 'Databases',
                'level' => 'Advanced',
                'price' => 2200,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'Database Design for Beginners',
                'slug' => 'database-design-for-beginners',
                'description' => 'Learn database tables, primary keys, foreign keys and normalization.',
                'category' => 'Databases',
                'level' => 'Beginner',
                'price' => 500,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'Advanced Git Workflows',
                'slug' => 'advanced-git-workflows',
                'description' => 'Practice Git rebasing, conflict resolution, branching strategies and team workflows.',
                'category' => 'Developer Tools',
                'level' => 'Advanced',
                'price' => 900,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'Command Line for Developers',
                'slug' => 'command-line-for-developers',
                'description' => 'Learn terminal commands, file navigation, scripts and everyday developer workflows.',
                'category' => 'Developer Tools',
                'level' => 'Beginner',
                'price' => 0,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'Introduction to Machine Learning',
                'slug' => 'introduction-to-machine-learning',
                'description' => 'Explore machine learning concepts, training data, classification and model evaluation.',
                'category' => 'AI & Data Science',
                'level' => 'Beginner',
                'price' => 1000,
                'instructor_id' => $usman->id,
                'is_published' => true,
            ],
            [
                'title' => 'Practical Data Analysis with Python',
                'slug' => 'practical-data-analysis-python',
                'description' => 'Analyze datasets using Python, data cleaning, statistics and data visualization.',
                'category' => 'AI & Data Science',
                'level' => 'Intermediate',
                'price' => 1700,
                'instructor_id' => $sarah->id,
                'is_published' => true,
            ],
            [
                'title' => 'Advanced Machine Learning Systems',
                'slug' => 'advanced-machine-learning-systems',
                'description' => 'Study model evaluation, feature engineering and practical machine learning pipelines.',
                'category' => 'AI & Data Science',
                'level' => 'Advanced',
                'price' => 3000,
                'instructor_id' => $usman->id,
                'is_published' => true,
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

    'object-oriented-php' => [
        [
            'title' => 'Classes and Objects',
            'content' => 'Learn how classes define properties and methods and how objects use them.',
            'is_published' => true,
        ],
        [
            'title' => 'Constructors and Encapsulation',
            'content' => 'Initialize objects with constructors and protect data using visibility modifiers.',
            'is_published' => true,
        ],
        [
            'title' => 'Inheritance and Interfaces',
            'content' => 'Explore inheritance, interfaces and code reuse in PHP.',
            'is_published' => true,
        ],
    ],

    'advanced-python-programming' => [
        [
            'title' => 'Advanced Functions and Closures',
            'content' => 'Explore closures, lambda expressions and higher-order functions.',
            'is_published' => true,
        ],
        [
            'title' => 'Decorators and Generators',
            'content' => 'Use decorators to extend functions and generators to process values efficiently.',
            'is_published' => true,
        ],
        [
            'title' => 'Exception Handling and Context Managers',
            'content' => 'Manage errors and resources using exceptions and context managers.',
            'is_published' => true,
        ],
    ],

    'javascript-essentials' => [
        [
            'title' => 'JavaScript Variables and Functions',
            'content' => 'Learn let, const, data types, functions and basic expressions.',
            'is_published' => true,
        ],
        [
            'title' => 'Arrays and Objects',
            'content' => 'Store and manipulate structured data using arrays and objects.',
            'is_published' => true,
        ],
        [
            'title' => 'DOM Manipulation and Events',
            'content' => 'Select HTML elements and respond to user interactions with JavaScript.',
            'is_published' => true,
        ],
    ],

    'building-rest-apis-laravel' => [
        [
            'title' => 'API Routes and Controllers',
            'content' => 'Create API endpoints and organize request handling in Laravel controllers.',
            'is_published' => true,
        ],
        [
            'title' => 'Validation and JSON Responses',
            'content' => 'Validate incoming requests and return consistent JSON responses.',
            'is_published' => true,
        ],
        [
            'title' => 'Authentication and Authorization',
            'content' => 'Protect API endpoints and control access to resources.',
            'is_published' => true,
        ],
    ],

    'advanced-css-layouts' => [
        [
            'title' => 'Advanced Flexbox',
            'content' => 'Build flexible layouts using alignment, wrapping and distribution properties.',
            'is_published' => true,
        ],
        [
            'title' => 'CSS Grid Systems',
            'content' => 'Create two-dimensional layouts with grid tracks, areas and responsive sizing.',
            'is_published' => true,
        ],
        [
            'title' => 'Responsive Design Patterns',
            'content' => 'Use media queries, fluid sizing and responsive layout techniques.',
            'is_published' => true,
        ],
    ],

    'mysql-query-optimization' => [
        [
            'title' => 'Understanding Database Indexes',
            'content' => 'Learn how indexes help databases locate records efficiently.',
            'is_published' => true,
        ],
        [
            'title' => 'Query Execution Plans',
            'content' => 'Inspect query execution plans to identify inefficient database operations.',
            'is_published' => true,
        ],
        [
            'title' => 'Optimizing Joins and Queries',
            'content' => 'Improve query performance through efficient joins, filtering and indexing.',
            'is_published' => true,
        ],
    ],

    'database-design-for-beginners' => [
        [
            'title' => 'Tables and Primary Keys',
            'content' => 'Design database tables and identify records using primary keys.',
            'is_published' => true,
        ],
        [
            'title' => 'Foreign Keys and Relationships',
            'content' => 'Connect tables using foreign keys and one-to-one or one-to-many relationships.',
            'is_published' => true,
        ],
        [
            'title' => 'Introduction to Normalization',
            'content' => 'Reduce unnecessary duplication by organizing data into related tables.',
            'is_published' => true,
        ],
    ],

    'advanced-git-workflows' => [
        [
            'title' => 'Interactive Rebasing',
            'content' => 'Rewrite local commit history and organize commits before sharing changes.',
            'is_published' => true,
        ],
        [
            'title' => 'Resolving Merge Conflicts',
            'content' => 'Identify conflicting changes and safely resolve Git merge conflicts.',
            'is_published' => true,
        ],
        [
            'title' => 'Collaborative Branching Strategies',
            'content' => 'Explore feature branches, pull requests and team collaboration workflows.',
            'is_published' => true,
        ],
    ],

    'command-line-for-developers' => [
        [
            'title' => 'Navigating the Terminal',
            'content' => 'Navigate directories and inspect files using command-line tools.',
            'is_published' => true,
        ],
        [
            'title' => 'File Management and Permissions',
            'content' => 'Create, move and manage files while understanding basic permissions.',
            'is_published' => true,
        ],
        [
            'title' => 'Shell Scripts and Automation',
            'content' => 'Combine terminal commands into scripts for repeatable developer tasks.',
            'is_published' => true,
        ],
    ],

    'introduction-to-machine-learning' => [
        [
            'title' => 'What Is Machine Learning?',
            'content' => 'Understand supervised learning, unsupervised learning and common ML applications.',
            'is_published' => true,
        ],
        [
            'title' => 'Preparing Training Data',
            'content' => 'Learn about datasets, features, labels and basic data preparation.',
            'is_published' => true,
        ],
        [
            'title' => 'Training and Evaluating Models',
            'content' => 'Explore model training, validation data and basic evaluation metrics.',
            'is_published' => true,
        ],
    ],

    'practical-data-analysis-python' => [
        [
            'title' => 'Loading and Exploring Data',
            'content' => 'Load datasets and inspect their structure using Python data tools.',
            'is_published' => true,
        ],
        [
            'title' => 'Cleaning and Transforming Data',
            'content' => 'Handle missing values, inconsistent formats and duplicate records.',
            'is_published' => true,
        ],
        [
            'title' => 'Data Visualization and Insights',
            'content' => 'Create visualizations and communicate patterns found in datasets.',
            'is_published' => true,
        ],
    ],

    'advanced-machine-learning-systems' => [
        [
            'title' => 'Feature Engineering',
            'content' => 'Transform raw data into useful features for machine learning models.',
            'is_published' => true,
        ],
        [
            'title' => 'Model Evaluation and Error Analysis',
            'content' => 'Compare models, analyze prediction errors and evaluate generalization.',
            'is_published' => true,
        ],
        [
            'title' => 'Machine Learning Pipelines',
            'content' => 'Organize data processing, model training and evaluation into repeatable pipelines.',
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
