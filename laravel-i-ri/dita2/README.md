# Dita 2 — Routes, Blade dhe të dhënat në ekran

## Synimi

Të lidhësh URL me view, të përdorësh parametra dhe të shfaqësh një listë me Blade.
Rezultati: dy ide në faqen kryesore dhe `/pershendetje/Arta` me përshëndetje personale.

## Para se të fillosh

Rikujto [ditën 1](../dita1/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 2.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. Një route është një rregull i qartë

Në `routes/web.php` kërko route e përshëndetjes:

```php
Route::get('/pershendetje/{name?}', function (string $name = 'nxënës') {
    return view('greeting', compact('name'));
})->name('greeting');
```

`{name?}` është parametër opsional. Pa emër përdoret “nxënës”. `compact('name')`
është mënyrë e shkurtër për `['name' => $name]`.
Provo `/pershendetje` dhe `/pershendetje/Arta`.
Mos deklaro dy routes `GET` për të njëjtën adresë: njëra mund ta zëvendësojë tjetrën.

## 2. Shfaqja e të dhënave

Hape `resources/views/home.blade.php`:

```blade
@forelse ($ideas as $idea)
    <article>
        <h2>{{ $idea['title'] }}</h2>
        <p>{{ $idea['description'] }}</p>
    </article>
@empty
    <p>Ende asnjë ide. Bëhu i pari!</p>
@endforelse
```

`$ideas` vjen nga route. `@forelse` përsërit bllokun dhe trajton edhe listën boshe.
`{{ }}` e escape-on tekstin: nëse dikush shkruan HTML, ai shfaqet si tekst.
Mos përdor `{!! !!}` për përmbajtje të përdoruesit.

## 3. Një layout për të gjitha faqet

`resources/views/layouts/app.blade.php` mban dokumentin HTML, navigimin dhe CSS.
Faqet e tjera përdorin:

```blade
@extends('layouts.app')
@section('content')
    <h1>Përshëndetje, {{ $name }}!</h1>
@endsection
```

`@yield('content')` në layout shënon vendin ku futet kjo pjesë.
`route('about')` prodhon URL nga emri; kur ndryshon adresa, linku vazhdon të funksionojë.
`asset('style.css')` ndërton adresën e CSS publike.

## 4. Eksperiment i drejtuar

Në route kryesore shto një element në array të ideve. Rifresko: shfaqen tri karta.
Pastaj përkohësisht dërgo `[]`: duhet të shfaqet mesazhi për listën boshe.
Ktheji të dhënat. Kështu provojmë dy degë të kodit.

GET përdoret për lexim. Nuk do të fshijmë ose ruajmë të dhëna përmes një linku GET.

## Punë e pavarur

1. Shto idenë “Oborri i gjelbër” në listë.
2. Shto fushën `author` te secila ide dhe shfaqe në kartë.
3. Shto linkun e përshëndetjes në navigim me `route('greeting', ['name' => 'Arta'])`.

**Sfidë:** Përdor `@if` për të shfaqur “Ide e veçantë” pranë një titulli të zgjedhur.

## Kontrolli i kuptimit

- A punon përshëndetja me dhe pa emër?
- A shfaqet mesazhi kur lista është boshe?
- Ku ndryshohet navigimi për të gjitha faqet?

Përgjigje: parametri opsional ka vlerë parazgjedhje; `@empty` trajton listën boshe;
navigimi është në layout. Kujdes me `home` kundrejt `Home`: në Linux emrat dallojnë.

[Kthehu te programi i plotë](../README.md) · [Dita 3](../dita3/README.md)
