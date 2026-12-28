<?php

use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/regjistrime', [RegistrationController::class, 'store'])->name('registration.store');
