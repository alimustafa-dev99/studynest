<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Api\LessonController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{slug}', [CourseController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/courses', [CourseController::class, 'store']);
    Route::put('/courses/{course}', [CourseController::class, 'update']);
    Route::patch('/courses/{course}', [CourseController::class, 'update']);
    Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
    Route::patch('/courses/{course}/publication', [CourseController::class,'setPublished',]);
});




//  lesson route


Route::get('/courses/{course}/lessons', [
    LessonController::class, 'index'
]);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/courses/{course}/lessons', [
        LessonController::class, 'store'
    ]);

    Route::patch('/courses/{course}/lessons/reorder', [
        LessonController::class, 'reorder'
    ]);

    Route::patch('/courses/{course}/lessons/{lesson}', [
        LessonController::class, 'update'
    ]);

    Route::delete('/courses/{course}/lessons/{lesson}', [
        LessonController::class, 'destroy'
    ]);
});
