<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Change this line
Route::resource('students', StudentController::class);

// To this:
Route::resource('student-crud-app', StudentController::class);