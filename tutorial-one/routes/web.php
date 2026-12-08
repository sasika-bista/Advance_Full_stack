
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Public routes
Route::get('/', function () {
    return view('students');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');

// Protected routes
Route::middleware('auth')->group(function () {
    
    Route::get("courses/search",[CourseController::class,"search"])
    ->name("course.search");

    Route::get('/students/data', [StudentController::class, 'data'])
    ->name('students.data');
    
    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

});
