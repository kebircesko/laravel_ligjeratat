<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
   public function index(Request $request)
{
    $response = Http::withoutVerifying()
        ->get('https://jsonplaceholder.typicode.com/users');

    if ($response->failed()) {
        $users = [];
    } else {
        $users = $response->json();
    }

    if ($request->filled('search')) {
        $search = strtolower($request->search);

        $users = array_filter($users, function ($user) use ($search) {
            return str_contains(strtolower($user['name']), $search);
        });
    }

    return view('users', ['users' => $users]);
}
}
