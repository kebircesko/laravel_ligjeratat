<!--
“Të gjitha linket e webfaqes në Laravel shkruhen në file web.php brenda folderit routes.”
-->
<?php

use Illuminate\Support\Facades\Route; // Kjo është një file ku ne mund të përcaktojmë të gjitha rrugët e webfaqes sonë në Laravel

//Routes = adresat e faqeve në Laravel,routes/ (hyrja në faqe)
// Route::get('/', function () { // Kjo është faqja kryesore e webfaqes
//     //return "Mirësevini në Laravel!";
//      return view('home');// Kjo është një mënyrë tjetër për të kthyer një view në Laravel
// });
Route::get('/', function () {
    return "TEST OK";
});

Route::get('/home', function () { // Kjo është faqja Home e webfaqes
    return "Kjo është Home Page";
});

Route::get('/about', function () { // Kjo është faqja About e webfaqes
   // return "Kjo është About Page";
    return view('about'); // Kjo është një mënyrë tjetër për të kthyer një view në Laravel
});

Route::get('/contact', function () { // Kjo është faqja Contact e webfaqes
   // return "Kjo është Contact Page";
    return view('contact'); // Kjo është një mënyrë tjetër për të kthyer një view në Laravel
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/navbar', function () {
    return view('partials.navbar');
});