<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/{id}', [StudentController::class, 'show'])->whereNumber('id');
Route::get('/about', [StudentController::class, 'about']);
Route::get('/contact', [StudentController::class, 'contact']);
