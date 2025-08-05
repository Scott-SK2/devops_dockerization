<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;


// Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/', [StudentController::class, 'index'])->name('students.home');


// Route to display all students
Route::get('/students', [StudentController::class, 'index'])->name('students.index');


Route::post('/students', [StudentController::class, 'store'])->name('students.store');




// Route to delete a student
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');


// Route to display a specific student
Route::get('/students/{student}', [StudentController::class, 'show']);




Route::get('/lessons', [LessonController::class, 'index'])->name('lessons.index');;


Route::get('/lessons/{lesson}/attendances', [AttendanceController::class, 'index'])->name('lessons.attendances');
Route::post('/lessons/{lesson}/attendances', [AttendanceController::class, 'store'])->name('lessons.attendances.store');
Route::get('/lessons/{lesson}/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');


Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

Route::resource('courses', CourseController::class);


Route::get('/lessons/create', [LessonController::class, 'store'])->name('lessons.create');
Route::post('/lessons', [LessonController::class, 'store'])->name('lessons.store');

Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');

