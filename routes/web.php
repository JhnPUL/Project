<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/signin', [AuthController::class, 'signin'])->name('signin');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup');
Route::get('/home', function () { return view('home');})->name('home');
Route::get('/program-curriculum', function () {return view('program_curriculum');})->name('program.curriculum');
Route::get('/elective-course', function () {return view('elective_course');})->name('elective.course');
Route::get('/contact', function () {return view('contact');})->name('contact');
