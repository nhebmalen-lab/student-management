<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
Route::get('/', [StudentController::class, 'index'])->name('home');
Route::view('/about', 'about')->name('about');

Route::resource('students', StudentController::class);
