<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProductController;

Route::get('/', [StudentController::class, 'index']); #kur dikush viziton faqen kryesore, do te shfaqet lista e studentave (index method)

// Route::get('/test', function () {
//     return "Kjo eshte faqja test";
// });

Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/{id}', [StudentController::class, 'show']);
Route::get('/about', [StudentController::class, 'about']);#get -> per te marre te dhenat nga serveri

Route::resource('products', ProductController::class); #resource route -> krijon te gjitha rruget per CRUD (index, show, create, store, edit, update, destroy)

/*
    nese nuk e bene load welcome.blade.php, atehere duhet ta beni me poshte:
    php artisan view:clear
    php artisan route:clear
    php artisan serve
*/
