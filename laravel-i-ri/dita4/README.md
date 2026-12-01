# Dita 4 — Forma, validimi dhe session

## Synimi

Të dërgosh një formë me POST, të refuzosh të dhëna të pavlefshme dhe ta shfaqësh rezultatin.
Rezultati: “Propozo një ide” shton ide që ruhen në session të këtij shfletuesi.

## Para se të fillosh

Rikujto [ditën 3](../dita3/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 4.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. GET e hap formën, POST e dërgon

Shiko `routes/web.php`, `IdeaController` dhe `resources/views/ideas`.
`Route::resource(...)->only(['create', 'store'])` krijon vetëm dy veprime:

| Metoda | Adresa | Veprimi |
| --- | --- | --- |
| GET | `/ideas/create` | `create`: shfaq formën |
| POST | `/ideas` | `store`: kontrollo dhe ruaj |

Kontrolloji me `php artisan route:list --path=ideas`.

## 2. Forma dhe CSRF

```blade
<form method="POST" action="{{ route('ideas.store') }}">
    @csrf
    @include('ideas._form')
</form>
```

Në kodin e gatshëm `@csrf` është brenda `_form`, prandaj mos e dyfisho kur e përfshin.
Tokeni CSRF e lidh dërgimin me session të aplikacionit. Mos e hiq mbrojtjen për ta rregulluar një `419`.
`name="title"` përcakton çelësin që lexon serveri. `id` dhe `for` lidhin fushën me etiketën.

## 3. Serveri duhet ta kontrollojë të dhënën

Metoda private `validated()` kthen vetëm fushat që kalojnë rregullat:

```php
$data = $request->validate([
    'title' => ['required', 'string', 'min:5', 'max:120'],
    'description' => ['required', 'string', 'min:10', 'max:2000'],
]);
```

Nëse dështon, Laravel ridrejton te forma me gabime dhe inputin e vjetër.
Në Blade, `old('title')` e rikthen titullin. `$errors->all()` jep mesazhet.
`required` në HTML është ndihmë për përdoruesin; validimi në server është i domosdoshëm.
Kemi disa mesazhe në shqip në `validated()`; rregullat e tjera përdorin gjuhën standarde të Laravel.

## 4. Ruajtja e përkohshme

`store()` lexon listën nga session, shton një ide dhe e shkruan përsëri:

```php
$ideas = $request->session()->get('ideas', []);
$ideas[] = $data;
$request->session()->put('ideas', $ideas);
return redirect()->route('home')->with('status', 'Ideja u shtua!');
```

Në shembullin e plotë vlera fillestare ka dy ide demonstrimi.
Session është ruajtje e lidhur me shfletuesin; nuk është lista e përbashkët e klasës.
Hape në incognito dhe krahasoje: idetë e shtuara nga dritarja e parë nuk shfaqen.
Mesazhi `status` është flash: përdoret për kërkesën pasuese.

Pas ruajtjes kthejmë redirect, që rifreskimi i faqes së rezultatit të mos dërgojë formën përsëri.

## Punë e pavarur

1. Dërgo formë të vlefshme dhe kontrollo mesazhin e suksesit.
2. Çaktivizo përkohësisht kufizimet HTML në DevTools dhe provo titull `abc`.
   Serveri duhet ta refuzojë; përshkrimi i shkruar duhet të ruhet në formë.
3. Shpjego pse forma në incognito ka listë tjetër.

**Sfidë:** Shto një mesazh shqip për rregullin `title.max`.

## Kontrolli i kuptimit

- A refuzohet titulli i shkurtër edhe pa validimin HTML?
- A mbetet inputi pas gabimit?
- A ndodh ruajtja me POST?

Përgjigje: serveri zbaton rregullat, `old()` e rikthen inputin, CSRF nuk e zëvendëson
validimin. Gabim i zakonshëm: fusha ka `id`, por mungon `name`.

[Kthehu te programi i plotë](../README.md) · [Dita 5](../dita5/README.md)
