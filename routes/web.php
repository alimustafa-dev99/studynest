<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\InstructorCourseController;
use App\Http\Controllers\InstructorLessonController;
use App\Http\Controllers\LessonController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses/{slug}', [HomeController::class, 'showCourse'])->name('courses.show');
Route::get('/lessons/{lesson}', [LessonController::class, 'show'])
    ->middleware('auth')
    ->name('lessons.show');

// Authentication
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated dashboard redirect
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

// Student pages
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'studentPage'])
            ->name('dashboard');

        Route::get('/my-learning', [HomeController::class, 'studentPage'])
            ->name('learning');

        Route::post('/courses/{course}/enroll',[EnrollmentController::class,'store'])
            ->name('courses.enroll');  
        Route::post('/lessons/{lesson}/complete', [LessonController::class, 'complete'])
            ->name('lessons.complete');

        Route::delete('/lessons/{lesson}/complete', [LessonController::class, 'uncomplete'])
            ->name('lessons.uncomplete');      
    });

// Instructor pages
Route::middleware(['auth', 'role:instructor'])
    ->prefix('instructor')
    ->name('instructor.')
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'instructorPage'])
            ->name('dashboard');

        Route::get('/courses', [InstructorCourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/create', [InstructorCourseController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [InstructorCourseController::class, 'store'])
            ->name('courses.store');

        Route::get('/courses/{course}/edit', [InstructorCourseController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{course}', [InstructorCourseController::class, 'update'])
            ->name('courses.update');

        Route::patch('/courses/{course}/publication', [InstructorCourseController::class, 'togglePublication'])
            ->name('courses.publication');

        Route::delete('/courses/{course}', [InstructorCourseController::class, 'destroy'])
            ->name('courses.destroy');

                
        Route::get(
            '/courses/{course}/lessons',
            [InstructorLessonController::class, 'index']
        )->name('courses.lessons.index');

        Route::post(
            '/courses/{course}/lessons',
            [InstructorLessonController::class, 'store']
        )->name('courses.lessons.store');

        Route::put(
            '/courses/{course}/lessons/{lesson}',
            [InstructorLessonController::class, 'update']
        )->name('courses.lessons.update');

        Route::patch(
            '/courses/{course}/lessons/{lesson}/move',
            [InstructorLessonController::class, 'move']
        )->name('courses.lessons.move');

        Route::delete(
            '/courses/{course}/lessons/{lesson}',
            [InstructorLessonController::class, 'destroy']
        )->name('courses.lessons.destroy');
    
    });

// Admin pages
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [HomeController::class, 'adminPage'])
            ->name('dashboard');
    });


    
