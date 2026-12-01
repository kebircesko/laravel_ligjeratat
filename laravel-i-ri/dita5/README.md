# Dita 5 — Databaza dhe Eloquent

## Synimi

Të dallosh migration nga model dhe të ruash ide që lexohen nga të gjithë shfletuesit.
Rezultati: idetë mbeten në SQLite edhe pas mbylljes së shfletuesit.

## Para se të fillosh

Rikujto [ditën 4](../dita4/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 5.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. Tri role të ndryshme

**Migration** krijon strukturën e tabelës. **Modeli** përfaqëson dhe lexon rreshtat.
**Seeder** mbush databazën me të dhëna fillestare. SQLite e ruan databazën në një skedar lokal.
`.env` zgjedh `DB_CONNECTION=sqlite`; Laravel përdor `database/database.sqlite`.

Nëse ndërton nga dita 4:

```bash
php artisan make:model Idea -m
```

Plotëso migration e krijuar me kolonat nga shembulli i ditës 5; mos krijo migration të dytë
me të njëjtën tabelë. Në checkpoint skedarët ekzistojnë tashmë.

## 2. Struktura e idesë

Në `database/migrations/2026_01_01_000100_create_ideas_table.php`:

```php
$table->id();
$table->string('title', 120);
$table->text('description');
$table->timestamps();
```

`id` identifikon rreshtin. `timestamps` shton `created_at` dhe `updated_at`.
Metoda `up()` krijon strukturën; `down()` e kthen ndryshimin mbrapsht.
Migration është historiku i strukturës, jo kopje e të dhënave.

## 3. Modeli dhe fushat e lejuara

Në `app/Models/Idea.php` përdorim atributin e Laravel 13:

```php
#[Fillable(['title', 'description'])]
class Idea extends Model
{
}
```

Importo `Illuminate\Database\Eloquent\Attributes\Fillable` dhe `Model`, si në skedarin e plotë.
Eloquent e lidh `Idea` me tabelën `ideas` sipas konventës.
`Fillable` përcakton fushat që lejohen të caktohen në grup; validimi kontrollon vlerat.
Janë dy mekanizma me detyra të ndryshme.

Në controller ndryshimet kryesore janë:

```php
$ideas = Idea::latest('id')->get();
Idea::create($data);
```

`$data` duhet të vijë nga `validated()`. Nuk përdorim `$request->all()` për ruajtje.
View tani merr objekte: përdor `$idea->title` në vend të `$idea['title']`.
Session nuk e ruan më listën; shërben vetëm për mesazhin e suksesit.

## 4. Krijo tabelat dhe të dhënat demo

```bash
php artisan migrate --seed
php artisan migrate:status
php artisan tinker
```

Brenda Tinker provo `App\Models\Idea::count();`, pastaj `exit`.
`DatabaseSeeder` përdor `firstOrCreate`, kështu ridërgimi i seeder nuk i dyfishon idetë demo.
Hape aplikacionin në dy shfletues: të dy lexojnë të njëjtën databazë.
Të dhënat e session të ditës 4 nuk kopjohen automatikisht.

Nëse migration është ekzekutuar dhe të duhen kolona të reja, krijo migration ndryshimi.
Mos ndrysho vetëm migration e vjetër duke pritur që `migrate` ta ekzekutojë sërish.

## Punë e pavarur

1. Shto një ide, ndale serverin, nise përsëri dhe kontrollo që ideja ekziston.
2. Lexo numrin e ideve me Tinker.
3. Shto një ide tjetër demonstrimi te seeder dhe ekzekuto `php artisan db:seed` dy herë.
   Ideja duhet të ekzistojë vetëm një herë.

**Sfidë:** Në kopjen e ushtrimit shto `school_year` me migration të re, pastaj lidhe me formën,
validimin, modelin dhe view. Mbaje ndryshimin në kopjen tënde.

## Kontrolli i kuptimit

- A mund ta shohë shfletuesi tjetër idenë e re?
- Cili skedar e përcakton strukturën dhe cili i lexon rreshtat?
- Pse `Fillable` nuk e zëvendëson `validate()`?

Përgjigje: migration përcakton tabelën; modeli kryen veprime mbi rreshtat;
fillable lejon emrat e fushave ndërsa validimi kontrollon përmbajtjen.

[Kthehu te programi i plotë](../README.md) · [Dita 6](../dita6/README.md)
