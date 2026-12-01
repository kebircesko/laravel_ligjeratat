<?php

// Dita 1 — Një URL hap një view; shfletuesi merr HTML nga serveri.

use Illuminate\Support\Facades\Route;

// GET / hap faqen kryesore. Emri home përdoret për të krijuar linke me route().
Route::get('/', function () {
    // view kërkon home.blade.php; ideas bëhet variabla $ideas në atë view. Listën do ta shfaqim në ditën 2.
    return view('home', ['ideas' => [['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']]]);
})->name('home');
// Kjo faqe statike hap about.blade.php pa pasur nevojë për metodë controller.
Route::view('/rreth-nesh', 'about')->name('about');

//klasa page i ri
Route::view('/klasa', 'klasa')->name('klasa');
