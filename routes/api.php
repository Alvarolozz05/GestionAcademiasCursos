<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AcademyController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseEnrollmentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// AuthController
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Academias
Route::apiResource('academies', AcademyController::class)->middleware('auth:sanctum');
Route::get('/academy/{academy}/courses', [AcademyController::class, 'courses']);

// Cursos
Route::apiResource('courses', CourseController::class)->middleware('auth:sanctum');
Route::get('/course/{course}/students', [CourseController::class, 'students'])->middleware('auth:sanctum');

// Matrículas
Route::post('/courses/{course}/enroll/{student}', [CourseEnrollmentController::class, 'enroll'])->middleware('auth:sanctum');
Route::delete('/courses/{course}/unenroll/{student}', [CourseEnrollmentController::class, 'unenroll'])->middleware('auth:sanctum');