<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <title>Regjistrimi</title>
    <style>
        body { font-family: sans-serif; max-width: 35rem; margin: 2rem auto; }
        input { display: block; width: 100%; padding: .4rem; margin-bottom: .3rem; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Regjistrimi</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form method="post" action="{{ route('registration.store') }}" novalidate>
        @csrf

        <label>Emri</label>
        <input name="name" value="{{ old('name') }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>Emaili</label>
        <input name="email" type="email" value="{{ old('email') }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>Mosha</label>
        <input name="age" type="number" value="{{ old('age') }}">
        @error('age') <p class="error">{{ $message }}</p> @enderror

        <label>Fjalëkalimi</label>
        <input name="password" type="password">
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <label>Përsërit fjalëkalimin</label>
        <input name="password_confirmation" type="password">

        <button type="submit">Regjistrohu</button>
    </form>

    <h2>Të regjistruarit</h2>
    <ul>
        @forelse ($registrations as $registration)
            <li>{{ $registration->name }} – {{ $registration->email }} ({{ $registration->age }} vjeç)</li>
        @empty
            <li>Ende nuk ka regjistrime.</li>
        @endforelse
    </ul>
</body>
</html>
{{--
# 1. Kontrollo çka është e instaluar
php -v                       # duhet PHP 8.2 ose më i ri
composer -V
php -m | grep -i sqlite      # nëse nuk del: sudo apt install php-sqlite3

# 2. Projekti
composer create-project laravel/laravel dita5
cd dita5

# 3. File-at e mësimit
php artisan make:model Registration -m
php artisan make:controller RegistrationController

# 4. Tabelat dhe serveri
php artisan migrate
php artisan serve            # http://127.0.0.1:8000

# 5. Për të parë të dhënat
php artisan tinker           # App\Models\Registration::all();

# 6. Me pa te dhenat ()

php artisan db:table registrations   # strukturën e tabelës (kolonat)
php artisan tinker                   # App\Models\Registration::all();

--}}

{{--
Llojet e komenteve:

Blade   ->  kllapa-vizë koment vizë-kllapa   ->  Jo, nuk dërgohet fare
HTML    ->  <!-- koment -->                  ->  Po, shihet te View Source
PHP     ->  // një rresht ose /* disa rreshta */  ->  Jo
--}}