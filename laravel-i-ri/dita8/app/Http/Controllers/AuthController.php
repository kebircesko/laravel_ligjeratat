<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Regjistrimi krijon llogari dhe e kyç përdoruesin menjëherë.
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            // Emaili duhet të ketë format të vlefshëm dhe të mos jetë përdorur në users.
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            // confirmed e krahason me password_confirmation; kërkojmë së paku 12 karaktere.
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);
        // User::casts() e ruan fjalëkalimin si hash.
        Auth::login(User::create($data));
        // Rigjenerojmë ID-në e session pas kyçjes për mbrojtje nga session fixation.
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    // Kyçja kontrollon kredencialet e një llogarie ekzistuese.
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        // Auth e krahason fjalëkalimin me hash-in; gabimi i përgjithshëm nuk zbulon nëse emaili ekziston.
        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Emaili ose fjalëkalimi është gabim.'])->onlyInput('email');
        }
        // Rigjenerojmë ID-në e session pas kyçjes për mbrojtje nga session fixation.
        $request->session()->regenerate();

        // Kthehemi te faqja e kërkuar para kyçjes ose, nëse mungon, te faqja kryesore.
        return redirect()->intended(route('home'));
    }

    // Dalja heq autentikimin, zbraz session e vjetër dhe krijon token të ri CSRF.
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
