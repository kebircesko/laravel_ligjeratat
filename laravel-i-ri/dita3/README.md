# Dita 3 — MVC dhe controller pa mister

## Synimi

Të zhvendosësh logjikën nga route në controller dhe ta shpjegosh ndarjen e përgjegjësive.
Rezultati në ekran është i njëjtë me ditën 2; organizimi i kodit bëhet më i qartë.

## Para se të fillosh

Rikujto [ditën 2](../dita2/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 3.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. Pse na duhet controller?

Route tregon **ku** dërgohet kërkesa. Controller vendos **çfarë** duhet bërë.
View vendos **si** duket rezultati. Model do të merret me të dhënat në ditën 5.
Kjo ndarje quhet MVC: Model, View, Controller.

Rrjedha sot: **GET / → IdeaController@index → home.blade.php**.
Mos shto pyetje të databazës brenda Blade.

## 2. Nga dita 2 në ditën 3

Nëse po punon mbi kopjen tënde të ditës 2, krijoje klasën:

```bash
php artisan make:controller IdeaController
```

Në projektin e gatshëm ajo ekziston; hape, mos e krijo përsëri.
`app/Http/Controllers/IdeaController.php` ka metodën `index` që përgatit array dhe kthen view:

```php
public function index(Request $request)
{
    $ideas = [
        ['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'],
    ];
    return view('home', compact('ideas'));
}
```

Ky fragment tregon një ide; skedari i plotë ka dy.
Laravel na jep objektin `Request` automatikisht. Sot nuk e përdorim ende;
nesër do të lexojmë formën dhe session prej tij.

Në `routes/web.php`:

```php
use App\Http\Controllers\IdeaController;

Route::get('/', [IdeaController::class, 'index'])->name('home');
```

Array tregon klasën dhe metodën që do të thirret.
Route e përshëndetjes ishte ushtrim i ditës 2 dhe nuk është pjesë e këtij checkpoint.

## 3. Lexoje gabimin para se ta ndryshosh kodin

- “Target class does not exist”: kontrollo `use`, namespace dhe emrin e klasës.
- “View not found”: kontrollo emrin dhe vendin e view.
- “Undefined variable”: controller duhet t'ia dërgojë variablën view.

Provo ta ndryshosh përkohësisht `view('home')` në `view('mungon')` dhe lexo gabimin.
Pastaj ktheje. Faqet e detajuara të gabimeve përdoren vetëm lokalisht (`APP_DEBUG=true`).

## Punë e pavarur

1. Shto një ide nga controller dhe shfaqe pa ndryshuar route.
2. Krijo `AboutController` me një metodë `index` dhe zhvendose aty faqen “Rreth nesh”.
3. Në çifte, një nxënës ndjek kërkesën në kod dhe tjetri shpjegon çdo hap.

**Sfidë:** Dërgo edhe `$pageTitle` nga controller në view.

## Kontrolli i kuptimit

- A ka route kryesore vetëm drejtimin te controller?
- A mbeti HTML në Blade?
- A mund ta ndryshosh listën pa prekur routes?

Përgjigje: controller përgatit të dhënat; view i shfaq. Ende nuk kemi model sepse
array nuk ruhet në databazë. MVC nuk do të thotë që çdo faqe kërkon patjetër një model.

[Kthehu te programi i plotë](../README.md) · [Dita 4](../dita4/README.md)
