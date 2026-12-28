<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('registration', [
            'registrations' => Registration::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'unique:registrations,email'],
            'age' => ['required', 'integer', 'between:16,99'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Shkruaje emrin.',
            'name.min' => 'Emri duhet të ketë së paku 2 karaktere.',
            'email.required' => 'Shkruaje emailin.',
            'email.email' => 'Shkruaj një adresë të vlefshme emaili.',
            'email.unique' => 'Ky email është regjistruar më parë.',
            'age.required' => 'Shkruaje moshën.',
            'age.between' => 'Mosha duhet të jetë ndërmjet 16 dhe 99 vjeç.',
            'password.required' => 'Shkruaje fjalëkalimin.',
            'password.min' => 'Fjalëkalimi duhet të ketë së paku 8 karaktere.',
            'password.confirmed' => 'Fjalëkalimet nuk përputhen.',
        ]);

        Registration::create($validated);

        return redirect()->route('registration.create')
            ->with('success', 'Regjistrimi u ruajt, '.$validated['name'].'!');
    }
}
