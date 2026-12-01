<?php

// Dita 2 — Routes me emra, parametra opsionalë dhe të dhëna për Blade.

use Illuminate\Support\Facades\Route;

// GET / hap faqen kryesore. Emri home përdoret për të krijuar linke me route().
Route::get('/', function () {
    // view kërkon home.blade.php; ideas bëhet variabla $ideas në atë view.
    return view('home', ['ideas' => [['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']]]);
})->name('home');
// Kjo faqe statike hap about.blade.php pa pasur nevojë për metodë controller.
Route::view('/rreth-nesh', 'about')->name('about');
// ? e bën emrin opsional; pa emër në URL përdoret vlera nxënës.
Route::get('/pershendetje/{name?}', function (string $name = 'nxënës') {
    // compact('name') krijon ['name' => $name], që lexohet në Blade si $name.
    return view('greeting', compact('name'));
})->name('greeting');
