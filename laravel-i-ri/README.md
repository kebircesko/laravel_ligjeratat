# Laravel për nxënës — nga dita 1 deri në ditën 9

Ndërtojmë **IdeHub**: një aplikacion ku nxënësit propozojnë ide për shkollën.
Çdo ditë shton një aftësi dhe përdor të njëjtin projekt, që konceptet të lidhen mes vete.
Materiali është në shqip, me kod të plotë, ushtrime dhe pyetje për diskutim.

## Si përdoret ky folder

Çdo `ditaN` është projekt Laravel i pavarur dhe përmban **zgjidhjen në fund të asaj dite**.
Lexoje `ditaN/README.md` për ligjëratën. Për ushtrimin nis nga dita paraprake;
për ta kontrolluar rezultatin hape projektin e ditës aktuale në një dritare tjetër.
Në ditën 1 nis nga vetë projekti `dita1`. Ndryshimet në një ditë nuk kalojnë automatikisht te tjetra.
Secila ditë ka databazën e vet; të dhënat e ditës paraprake nuk transferohen.

| Dita | Tema | Rezultati i dukshëm |
| --- | --- | --- |
| [1](dita1/README.md) | PHP i nevojshëm, HTTP, Laravel, Artisan | Faqja e parë |
| [2](dita2/README.md) | Routes, parametra, Blade, layout | Listë idesh dhe përshëndetje personale |
| [3](dita3/README.md) | MVC dhe controllers | Logjika ndahet nga routes |
| [4](dita4/README.md) | Forma, POST, CSRF, validimi, session | Shtim idesh pa databazë |
| [5](dita5/README.md) | SQLite, migrations, Eloquent, seeders | Idetë ruhen në databazë |
| [6](dita6/README.md) | CRUD dhe route model binding | Lexim, ndryshim dhe fshirje |
| [7](dita7/README.md) | Relacione, kërkim dhe pagination | Kategori dhe kërkim funksional |
| [8](dita8/README.md) | Regjistrim, kyçje, middleware, autorizim | Secili ndryshon vetëm idetë e veta |
| [9](dita9/README.md) | JSON API, Resources dhe teste | API e kontrolluar dhe projekt i testuar |

## Përgatitja — vetëm një herë për secilin projekt

Nevojiten PHP **8.3+**, Composer 2 dhe shtesat standarde të Laravel, përfshirë
`pdo_sqlite`, `mbstring`, `xml`, `curl` dhe `fileinfo`. Kontrollo `php -v` dhe `composer --version`.
Përdorim Laravel **13.x**, sipas projektit ekzistues; versionet konkrete janë në `composer.lock`.
CSS-ja është në `public/style.css`, prandaj këta shembuj nuk kërkojnë Node, npm ose Vite.

Nga terminali i folderit kryesor të këtij repository:

```bash
cd laravel-i-ri/dita1
composer run setup
php artisan serve
```

Hape <http://127.0.0.1:8000>. `setup` instalon paketat, krijon `.env`, gjeneron çelësin,
krijon SQLite dhe ekzekuton migrations me seeders. Për një ditë tjetër ndale serverin me
`Ctrl+C`, kthehu një nivel me `cd ..`, hyr në `dita2` (ose ditën që të duhet) dhe përsëriti dy komandat.
Nëse je në rrënjën e repository, përdor `cd laravel-i-ri/ditaN`.

Në ditët 1–4 session dhe cache janë në skedarë; databaza për idetë fillon në ditën 5.
`composer run setup` kërkon internet herën e parë. `.env`, `vendor` dhe SQLite nuk futen në Git.
Mos kopjo çelësa ose të dhëna private nga aplikacione të tjera.

Në ditët 8–9 mund të regjistrosh llogari ose të përdorësh llogarinë lokale të demonstrimit:
`nxenesi@example.com` / `MesojLaravel123!`. Këto kredenciale janë vetëm për klasë.

## Ritmi i rekomanduar

Një ditë është një njësi me rreth 100–120 minuta punë. Nëse ora zgjat 45 minuta,
ndaje njësinë në shpjegim/demonstrim dhe ushtrim/rishikim. Para ditës 1 nxënësit duhet të dinë
HTML bazik dhe variabla, arrays, funksione e kushte në PHP. Ditët 7–9 mund të kërkojnë dy seanca.

Për secilën ditë: 10 minuta rikujtim, 20 shpjegim, 35 demonstrim, 30 punë në çifte,
15 diskutim dhe kontroll. Nxënësit duhet të parashikojnë rezultatin para ekzekutimit.
Shtesat me shenjën **Sfidë** janë opsionale.

## Çfarë është përmirësuar

- Një projekt i vazhdueshëm e bën më të qartë lidhjen ndërmjet koncepteve.
- Routes nuk përsëriten për të njëjtin URI dhe metodë; përdoren emra të qartë.
- Middleware i personalizuar dhe regex shtyhen pas bazave; `auth` mësohet me rast praktik.
- SQLite shmang konfigurimin e MySQL në orët e para.
- API-ja ndërtohet brenda projektit, kështu ora nuk varet nga faqe të jashtme.
- CSRF, validimi dhe autorizimi futen aty ku lind nevoja për to.
- Përfshihen relacionet, kërkimi, pagination dhe teste që kapin sjellje reale.

Mos i quaj të vjetra konceptet që mbeten thelbësore: MVC, Blade, migrations dhe Eloquent
janë ende baza të dobishme. Nuk nevojiten React, Docker, Redis ose shërbime AI për t'i kuptuar ato.

## Kur diçka nuk punon

| Shenja | Kontrolli |
| --- | --- |
| `vendor/autoload.php` mungon | `composer install` brenda ditës së saktë |
| `No application encryption key` | `php artisan key:generate` pas krijimit të `.env` |
| SQLite mungon | Përsërite `composer run setup` |
| `no such table` | `php artisan migrate --seed` |
| `419` në formë | Kontrollo `@csrf`, rifresko formën dhe përdor të njëjtin host |
| `404` për një ide | ID-ja duhet të ekzistojë në databazën e asaj dite |
| `403` kur ndryshon idenë | Në ditët 8–9 duhet të jesh pronari |
| `429` gjatë kyçjes | Prit një minutë pas shumë tentimeve |
| Porti 8000 është i zënë | Ndale serverin tjetër ose përdor `php artisan serve --port=8001` |

`php artisan route:list` tregon rrugët. `php artisan optimize:clear` pastron konfigurimin e ruajtur.
Mos përdor `migrate:fresh` në databazë me punë që dëshiron ta ruash: ajo i fshin tabelat.

## Burimet zyrtare

Materiali është kontrolluar kundrejt dokumentacionit të Laravel 13 më 24 nëntor 2026:
[instalimi](https://laravel.com/docs/13.x/installation),
[routing](https://laravel.com/docs/13.x/routing),
[Blade](https://laravel.com/docs/13.x/blade),
[validimi](https://laravel.com/docs/13.x/validation),
[Eloquent](https://laravel.com/docs/13.x/eloquent),
[autentikimi](https://laravel.com/docs/13.x/authentication),
[HTTP tests](https://laravel.com/docs/13.x/http-tests).
