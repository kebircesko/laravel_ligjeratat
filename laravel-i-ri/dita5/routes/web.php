<?php

// Dita 5 — Eloquent ruan dhe lexon idetë nga databaza SQLite.

use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;

// Kërkesa GET / ekzekuton metodën index në IdeaController.
Route::get('/', [IdeaController::class, 'index'])->name('home');
// Kjo faqe statike hap about.blade.php pa pasur nevojë për metodë controller.
Route::view('/rreth-nesh', 'about')->name('about');
// only krijon vetëm GET /ideas/create (create) dhe POST /ideas (store).
Route::resource('ideas', IdeaController::class)->only(['create', 'store']);
