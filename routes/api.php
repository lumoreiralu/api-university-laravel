<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;


// --- SECCIÓN PÚBLICA ---
Route::get('/degrees', [DegreeController::class, 'showDegrees']);
Route::get('/degrees/{id}', [DegreeController::class, 'showDegree']); 

Route::get('/courses', [CourseController::class, 'showCourses']);
Route::get('/courses/{id}', [CourseController::class, 'showCourse']);

Route::post('/login', [UserController::class, 'login']);

// --- SECCIÓN PROTEGIDA (Middlewares) ---

//Route::middleware(['auth:sanctum'])->group(function () {
    
    // Carreras (Degrees)
    Route::post('/degrees', [DegreeController::class, 'newDegree']);
    Route::put('/degrees/{id}', [DegreeController::class, 'updateDegree']);
    Route::delete('/degrees/{id}', [DegreeController::class, 'deleteDegree']);

    // Cursos (Courses)

    Route::post('/courses', [CourseController::class, 'newCourse']);
    Route::put('/courses/{id}', [CourseController::class, 'updateCourse']);
    Route::delete('/courses/{id}', [CourseController::class, 'deleteCourse']);

    Route::post('/logout', [UserController::class, 'logout']);
//});