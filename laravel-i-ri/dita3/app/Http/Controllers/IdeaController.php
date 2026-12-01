<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Controller lidh kërkesën HTTP me përgatitjen e të dhënave dhe përgjigjen.
class IdeaController extends Controller
{
    // index përgatit listën që do të shfaqet në home.blade.php.
    public function index(Request $request)
    {
        // Sot përdorim një array; këto të dhëna ende nuk ruhen në databazë.
        $ideas = [['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']];

        // compact e dërgon $ideas në view; HTML shkruhet në Blade, jo në controller.
        return view('home', compact('ideas'));
    }
}
