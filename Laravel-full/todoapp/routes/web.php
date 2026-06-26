<?php

use App\Http\Controllers\TodoApp;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[TodoApp::class,'index'])->name('home');
Route::get('/create',[TodoApp::class,'create'])->name('create');
Route::post('/store',[TodoApp::class,'store'])->name('store');
Route::get('/show',[TodoApp::class,'show'])->name('show');
Route::get('/edit/{id}',[TodoApp::class,'edit'])->name('edit');
Route::put('/update/{id}',[TodoApp::class,'update'])->name('update');

Route::resource('todos', TodoApp::class);




