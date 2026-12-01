<?php

// Dita 8 — Autentikimi identifikon përdoruesin; autorizimi kontrollon pronësinë.

use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;

// Kërkesa GET / ekzekuton metodën index në IdeaController.
Route::get('/', [IdeaController::class, 'index'])->name('home');
// Kjo faqe statike hap about.blade.php pa pasur nevojë për metodë controller.
Route::view('/rreth-nesh', 'about')->name('about');
// Vetëm përdoruesi i kyçur hap format dhe dërgon krijim, ndryshim ose fshirje.
Route::middleware('auth')->group(function () {
    Route::resource('ideas', IdeaController::class)->except(['index', 'show']);
});
// Leximi i një ideje mbetet publik; /ideas/create duhet të regjistrohet para /ideas/{idea}.
Route::resource('ideas', IdeaController::class)->only(['show']);

use App\Http\Controllers\AuthController;

// guest lejon këto faqe vetëm kur përdoruesi nuk është i kyçur.
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    // throttle:5,1 kufizon kërkesat në pesë për minutë sipas çelësit të kufizuesit.
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});
// Dalja ndryshon session, prandaj bëhet me POST dhe kërkon kyçje e CSRF në formë.
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
