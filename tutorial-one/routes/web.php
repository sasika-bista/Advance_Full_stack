
<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
return view('student');
});

Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');