<?php

// Dita 6 — CRUD: krijimi, leximi, ndryshimi dhe fshirja e ideve.

use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;

// Kërkesa GET / ekzekuton metodën index në IdeaController.
Route::get('/', [IdeaController::class, 'index'])->name('home');
// Kjo faqe statike hap about.blade.php pa pasur nevojë për metodë controller.
Route::view('/rreth-nesh', 'about')->name('about');
// resource krijon routes CRUD; index përjashtohet sepse lista hapet tashmë te /.
Route::resource('ideas', IdeaController::class)->except(['index']);
