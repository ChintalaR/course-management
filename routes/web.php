<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login','auth.login')->name('login');
Route::view('/register','auth.register')->name('register');

Route::post('/login',[UserController::class,'authenticate'])->name('authenticate');
Route::post('/register',[UserController::class,'registration'])->name('registration');
Route::get('/logout',[UserController::class,'logout'])->name('logout');

Route::middleware('role:student,teacher')->group(function(){
    Route::resource('course', CourseController::class)->only('index');
});

Route::middleware('role:teacher')->group(function(){
    Route::resource('course',CourseController::class)->except('index');
});

Route::middleware('role:student')->group(function(){
    Route::resource('enrollment', EnrollmentController::class);
});
