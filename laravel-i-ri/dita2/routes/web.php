<?php

use Illuminate\Support\Facades\Route;

// Çelësi 'students' bëhet variabla $students në faqen Blade.
Route::view('/', 'detyreklase::index', [
    'students' => [
        ['name' => 'Arta', 'points' => 95],
        ['name' => 'Luan', 'points' => 78],
        ['name' => 'Era', 'points' => 87],
    ],
])->name('home');

Route::redirect('/detyre-klase', '/');
