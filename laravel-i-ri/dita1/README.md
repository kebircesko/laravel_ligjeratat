# Dita 1 — Faqja e parë dhe mënyra si mendon Laravel

## Synimi

Të shpjegosh çfarë bën serveri, të nisësh Laravel dhe të ndryshosh faqen e parë.
Rezultati: `/` shfaq “Idetë e klasës”, ndërsa `/rreth-nesh` tregon qëllimin e projektit.

## Para se të fillosh

Nise me udhëzuesin kryesor dhe puno në `dita1`.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. Rikujtimi i PHP që na duhet

```php
$name = 'Arta';
$idea = ['title' => 'Klubi i robotikës'];
$ideas = [$idea];
foreach ($ideas as $item) {
    echo $item['title'];
}
```

Variabla mban një vlerë. Array me çelësa përshkruan një ide; një array tjetër mban listën.
Funksioni grupon një veprim. Klasa grupon të dhëna dhe metoda. `use` importon emrin e një klase;
`namespace` e vendos klasën në grupin e saj. Nuk kemi nevojë t'i zotërojmë të gjitha sot.

## 2. Çfarë ndodh kur hapim një URL?

Shfletuesi dërgon një kërkesë HTTP. Serveri ekzekuton PHP dhe kthen përgjigje HTML.
Laravel është një framework: ofron pjesë të gatshme për routes, forma, databaza dhe siguri.
Artisan është mjeti i tij në terminal. Composer instalon bibliotekat PHP.

Rrjedha e sotme: **shfletuesi → route → view → HTML**.
CSS ndërron pamjen; PHP përgatit përmbajtjen në server.

## 3. Nise projektin

Ndiqi komandat e [udhëzuesit kryesor](../README.md#përgatitja--vetëm-një-herë-për-secilin-projekt).
Pastaj, në terminal tjetër brenda `dita1`:

```bash
php artisan --version
php artisan route:list
```

Mbaje serverin hapur gjatë punës. Çdo komandë `php artisan` bëhet brenda projektit që ka skedarin `artisan`.

## 4. Lexoje vetëm kodin që na duhet

Në `routes/web.php`:

```php
Route::get('/', function () {
    return view('home', ['ideas' => []]);
})->name('home');
```

Ky është një shembull i thjeshtuar i route ekzistuese; lista e plotë aty ka dy ide.
`get` i përgjigjet leximit të faqes. `/` është adresa. Funksioni kthen view.
`view('home')` kërkon `resources/views/home.blade.php`. `name('home')` emërton rrugën.

Hape atë view dhe ndrysho tekstin në paragrafin hyrës. Rifresko shfletuesin.
Sot lista dërgohet në view, por do ta shfaqim në ditën 2.

| Vendi | Për çfarë shërben |
| --- | --- |
| `routes/web.php` | Adresat e aplikacionit |
| `resources/views` | HTML dhe Blade |
| `app/Http/Controllers` | Logjika e kërkesave, nga dita 3 |
| `app/Models` | Modelet e databazës, nga dita 5 |
| `database/migrations` | Struktura e tabelave |
| `public` | Skedarët publikë si CSS |
| `.env` | Konfigurimi lokal; mos e publiko |

Nuk ndryshojmë `vendor`: Composer e menaxhon atë.

## Punë e pavarur

1. Ndrysho përshëndetjen dhe emrin e projektit në layout.
2. Ndrysho përmbajtjen e faqes “Rreth nesh”.
3. Shto `/klasa` me `Route::view` dhe një view të re që përdor layout ekzistues.

**Sfidë:** Shto një link për faqen e klasës në navigim.

## Kontrolli i kuptimit

- A shihet ndryshimi pas rifreskimit?
- A mund ta tregosh rrugën nga URL te skedari Blade?
- Pse nuk hapet një skedar PHP si faqe duke klikuar dy herë mbi të?

Përgjigje për mësimdhënësin: route përcakton veprimin, view përgatit HTML;
PHP duhet të ekzekutohet nga serveri. Gabim i zakonshëm: terminali është në folderin e gabuar.

[Kthehu te programi i plotë](../README.md) · [Dita 2](../dita2/README.md)
