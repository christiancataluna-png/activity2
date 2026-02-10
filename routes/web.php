<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;


Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{id}', [StudentController::class, 'show'])
	->whereNumber('id')
	->name('students.show');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])
	->whereNumber('id')
	->name('students.edit');
Route::put('/students/{id}', [StudentController::class, 'update'])
	->whereNumber('id')
	->name('students.update');
Route::delete('/students/{id}', [StudentController::class, 'destroy'])
	->whereNumber('id')
	->name('students.destroy');

Route::get('/courses', [CourseController::class, 'index']);
Route::post('/courses', [CourseController::class, 'store']);
Route::delete('/courses/{id}', [CourseController::class, 'destroy']);
Route::get('/courses/{id}', [CourseController::class, 'show']);
Route::put('/courses/{id}', [CourseController::class, 'update']);