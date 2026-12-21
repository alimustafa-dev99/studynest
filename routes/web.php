<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;

Route::get('/', [HomeController::class, 'index'])->name('home');


// registeration Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Login routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

//logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//dashboard route 
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Student page
Route::get('/my-learning',[HomeController::class,'studentPage'])->middleware(['auth', 'role:student'])->name('student.learning');

// Instructor page
Route::get('/instructor/courses', [HomeController::class,'instructorPage'])->middleware(['auth', 'role:instructor'])->name('instructor.courses');

// Admin page
Route::get('/admin', [HomeController::class,'adminPage'])->middleware(['auth', 'role:admin'])->name('admin.dashboard');