<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;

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

Route::get('/', function () {
    return view('blog.home',['username'=>'Arianit']);
});

Route::get('/alert', function () {
    return view('blog.home',['alert'=>'<script> alert("Hello Laravel");</script>']);
});


Route::get('/blog', function () {
    return view('blog.home',[
        'username'=>'Arianit',
        'alert'=>'<script> alert("Hello Laravel");</script>',
        'paragraf'=>'<p>Shkolla Digjitale</p>',
        'h1'=>'<h1>Shkolla Digjitale</h1>',
        'name'=>["Arianit","Tershnjaku",30],
        'age'=>30
    ]);
});


Route::get('/about', function(){
    return view('blog.about',[
        'username'=>"Arianit Tershnjaku",
        'age'=>30,
        'subject'=>[]
    ]);
});