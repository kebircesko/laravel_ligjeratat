# Dita 6 — CRUD i plotë

## Synimi

Të shfaqësh një ide, ta ndryshosh dhe ta fshish me metodat e duhura HTTP.
Rezultati: lista, detajet, forma e shtimit dhe forma e ndryshimit punojnë së bashku.

## Para se të fillosh

Rikujto [ditën 5](../dita5/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 6.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. Katër veprimet bazë

CRUD do të thotë Create, Read, Update, Delete. Në këtë ditë aplikacioni është ende
një demo publike: përdoruesit nuk janë ndarë në llogari. Ditën 8 e kufizojmë ndryshimin sipas pronarit.

```php
Route::resource('ideas', IdeaController::class)->except(['index']);
```

`index` përdoret tashmë te `/`, prandaj nuk e dyfishojmë.

| HTTP | URL | Metoda | Emri |
| --- | --- | --- | --- |
| GET | `/` | index | home |
| GET | `/ideas/create` | create | ideas.create |
| POST | `/ideas` | store | ideas.store |
| GET | `/ideas/{idea}` | show | ideas.show |
| GET | `/ideas/{idea}/edit` | edit | ideas.edit |
| PUT/PATCH | `/ideas/{idea}` | update | ideas.update |
| DELETE | `/ideas/{idea}` | destroy | ideas.destroy |

## 2. Route model binding

```php
public function show(Idea $idea)
{
    return view('ideas.show', compact('idea'));
}
```

Laravel e lexon ID-në nga `{idea}` dhe e kërkon modelin automatikisht.
Kur ID-ja nuk ekziston, kthen `404`. Emri i parametrit duhet të përputhet.
Kjo nuk kontrollon pronarin: autorizimi është hap i veçantë në ditën 8.

## 3. Ndryshimi dhe ripërdorimi i formës

`create.blade.php` dhe `edit.blade.php` përfshijnë të dyja `_form.blade.php`.
Në formën e ndryshimit:

```blade
<form method="POST" action="{{ route('ideas.update', $idea) }}">
    @method('PUT')
    @include('ideas._form')
</form>
```

`@csrf` është brenda partial-it. HTML forma dërgon GET ose POST;
`@method('PUT')` shton fushën që Laravel e interpreton si PUT.
`old('title', $idea->title ?? '')` i jep përparësi inputit pas gabimit,
pastaj vlerës së ruajtur, pastaj tekstit bosh për krijim.

Controller përdor të njëjtin validim për të dy veprimet:

```php
$idea->update($this->validated($request));
return redirect()->route('ideas.show', $idea);
```

## 4. Fshirja

`show.blade.php` ka formë POST me `@method('DELETE')` dhe `@csrf`.
Në `destroy()`, `$idea->delete()` e fshin rreshtin dhe kthehet lista.
Një link GET nuk duhet të fshijë të dhëna. Në këtë version fshirja është përfundimtare;
përdor të dhëna ushtrimi gjatë demonstrimit.

## 5. Provo gjithë ciklin

Shto një ide të dallueshme → hape → ndrysho titullin → rifresko → fshije → provo URL e vjetër.
URL e fundit duhet të kthejë 404. Provo edhe ndryshim me titull tepër të shkurtër:
vlera në databazë duhet të mbetet ajo e mëparshmja.

## Punë e pavarur

1. Kryeje ciklin CRUD me idenë “Turneu i shahut”.
2. Shto datën e krijimit në faqen e detajeve me `$idea->created_at->format('d.m.Y')`.
3. Shto link “Anulo” në formën e ndryshimit.

**Sfidë:** Shto konfirmim në shfletues para fshirjes; shpjego pse ai nuk zëvendëson autorizimin.

## Kontrolli i kuptimit

- A kthen 404 një ID që nuk ekziston?
- A përdor përditësimi PUT dhe fshirja DELETE?
- A ripërdoret e njëjta formë dhe i njëjti validim?

Përgjigje: binding trajton mungesën e rreshtit; `@method` përcakton metodën;
partial shmang dy kopje që mund të ndryshojnë gabimisht.

[Kthehu te programi i plotë](../README.md) · [Dita 7](../dita7/README.md)
