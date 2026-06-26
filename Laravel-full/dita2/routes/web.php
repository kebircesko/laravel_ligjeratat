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

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get('/doge', function () {
//     return "<h1>Kripto</h1>";
// });

// Route::get('/home', function () {
//     return view('home');
// });

// Route::get('/about', function () {
//     return view('about');
// });

// //CSRF Protection (Cross Site Request Forgery)
 
//     // Route::get($uri, $callback);

//     // Route::post($uri, $callback);

//     // Route::put($uri, $callback);

//     // Route::patch($uri, $callback);

//     // Route::delete($uri, $callback);

//     // Route::options($uri, $callback);


//     //Perdoret per te gjitha vlerat

// Route::match(['get', 'post'], '/contact', function () {  
//     return view('contact');
// });  

// Route::any('/any', function ()   
// {  
// // 
// }); 

// //Example with route parameters
// //Id page
// Route::get('/product/{id}', function ($id) {
//     return "Product: $id";
// });

// //Optional Parameters
// //User page
// Route::get('user/{name?}', function ($name=null): string 
// {  
//     return "Hello ". $name;  
// });  

// //User page default
// Route::get('admin/{name?}', function ($name = 'Arianit') 
// {  
//     return $name;  
// });

// //Name page
// Route::get('users/{name?}', function ($name=null) 
// {  
//     return $name;
    
// })->where('name','[a-zA-ZëË]+');  


// // //User id
// Route::get('user1/{id?}', function ($id=null) 
// {  
//     return "id is : ". $id;  

// })->where('id','[0-9]+');  


// //Global Constraints

//     Route::get('Arianit/{id}', function ($id) {  
//         return $id;  
//     });  
//     Route::get('post/{id}', function ($id) {  
//         return $id;  
//     });  
   
   
//    //Laravel Named Routes      1
   
//    Route::get('user/{id}/profile',function($id)  
//    {  
//        //Pyetje: Si mundem me e nxjerr ne link id qe e shenoje ne URL?
//       $url=url('profile',['id'=>$id]);  
//        return $url;
//    });  
   
   
//    //Navigating from one route to another using named routes  4
   
//    Route::get('/home',function()  
//    {  
//      return view('home');  
//    });  
     
//    Route::get('admin2',function()  
//    {  
//      $url=route('admin2');  
//     return $url;  
//    })->name('admin2'); 

//     //Redirect Route  5
//     Route::middleware('age')->get('/voto/{age}', function () {
//         return view('home');
//     })->name('home');


    //Route controller  6
    Route::resource('/', AdminController::class);
    
    Route::get('/', [PostController::class, 'index']);

    // Route::get('/contact', [AdminController::class, 'create']);

    // Route::post('/store', [AdminController::class, 'store'])->name('store');

    Route::match(['get', 'post'], '/contact', [AdminController::class, 'create']);
    
    Route::post('/store', [AdminController::class, 'store'])->name('store');

    
    