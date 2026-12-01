# Dita 9 — JSON API, teste dhe prezantimi final

## Synimi

Të shpjegosh ndryshimin mes HTML dhe JSON, të kontrollosh fushat publike dhe të testosh sjelljet kryesore.
Rezultati: `/api/ideas` jep JSON të faqëzuar dhe testet kontrollojnë projektin.

## Para se të fillosh

Rikujto [ditën 8](../dita8/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 9.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. E njëjta e dhënë, një përgjigje tjetër

Faqja HTML është për lexim në shfletues. JSON është format të dhënash që mund të lexohet
nga JavaScript ose aplikacione të tjera. API-ja jonë publike është **vetëm për lexim**.
Nuk instalojmë Sanctum sepse nuk kemi shkrim ose autentikim me token në këtë API.

Në `routes/web.php`:

```php
Route::get('/api/ideas', function () {
    return IdeaResource::collection(
        Idea::with('category')->latest('id')->paginate(6)
    );
})->middleware('throttle:60,1')->name('api.ideas');
```

Fragmenti kërkon importet ose emrat e plotë të klasave; skedari i gatshëm përdor emra të plotë.
Prefiksi `/api` është pjesë e URL këtu, nuk krijon automatikisht middleware API.
Endpoint-i jeton në `web.php` dhe kalon në middleware web. GET nuk kërkon CSRF.
Kjo zgjedhje e mban shembullin të vogël; një API me token dhe shkrim është hap i mëvonshëm.

## 2. Resource kontrollon çfarë del jashtë

`app/Http/Resources/IdeaResource.php` kthen vetëm `id`, `title`, `description` dhe emrin e kategorisë.
Nuk serializojmë përdoruesin dhe nuk nxjerrim email, fjalëkalim ose fusha të panevojshme.
Përgjigjja e faqëzuar ka `data`, `links` dhe `meta`.

```bash
curl -H 'Accept: application/json' http://127.0.0.1:8000/api/ideas
```

Mund ta hapësh edhe në shfletues. `?page=2` kalon në faqen tjetër.
Kufizimi `throttle:60,1` ndihmon të mos pranojmë pafund kërkesa nga i njëjti klient.

## 3. Një test kontrollon një sjellje

Testet janë në `tests/Feature`. Nisi nga folderi `dita9`:

```bash
php artisan test
```

`RefreshDatabase` i përgatit tabelat; `phpunit.xml` përdor SQLite `:memory:` gjatë testeve.
Kjo nuk është databaza lokale me idetë e demonstrimit. Mos e drejto testimin te databazë reale.
`actingAs($user)` simulon përdoruesin; `assertForbidden()` pret status 403.

Lexo `IdeaTest.php` para ekzekutimit. Testet kontrollojnë:

- mysafiri ridrejtohet kur tenton të krijojë;
- të dhënat e pavlefshme nuk ruhen;
- pronari caktohet nga përdoruesi i kyçur;
- pronari ndryshon dhe fshin idenë;
- një përdorues tjetër nuk ndryshon ose fshin;
- kërkimi dhe faqëzimi kthejnë rezultatet e pritshme;
- API ka formën e duhur dhe nuk nxjerr fushat private;
- regjistrimi, kyçja dhe dalja ruajnë sjelljen e pritur.

Testet e Laravel zakonisht e anashkalojnë CSRF në ambientin e testimit;
kalimi i tyre nuk provon që çdo formë ka `@csrf`. Kontrolloje edhe nga shfletuesi.

## 4. Eksperimenti që tregon vlerën e testit

Në një kopje ushtrimi hiqe përkohësisht `Gate::authorize` nga `update()`.
Ekzekuto testin për përdoruesin e huaj: duhet të dështojë.
Rikthe kontrollin dhe ekzekuto testet. Mos e lër projektin pa autorizim.

## 5. Prezantimi final

Secili grup ka pesë minuta: paraqet problemin, krijon ide, e kërkon, e ndryshon,
provon ndalimin për përdorues tjetër dhe tregon JSON-in. Pastaj shpjegon rrjedhën:
**request → route → middleware → controller → model → view/resource → response**.

Vlerësimi: 4 pikë për CRUD e saktë, 2 për validim, 2 për autorizim,
1 për kërkim/API dhe 1 për shpjegimin e rrjedhës. Maksimumi 10 pikë.
Nxënësi që e shpjegon zgjidhjen dhe e përshtat vetë e ka kuptuar konceptin.

## Punë e pavarur

1. Nisi testet dhe shpjego një test me fjalët e tua.
2. Shto një test që një ID e munguar kthen 404.
3. Shto fushën publike `created_at` në Resource dhe përditëso pritjen e testit për fushat.

**Sfidë:** Ndërto filtër sipas kategorisë edhe për API dhe testo rezultatet.
Pas kursit mund të vazhdoni me ngarkim imazhesh, policies, HTTP Client dhe queues,
secilën si një njësi të veçantë pasi të kuptohen bazat.

## Kontrolli i kuptimit

- A shfaq API vetëm fushat e planifikuara?
- A dështoi testi kur e hoqe kontrollin e autorizimit dhe a kaloi pasi e riktheve?
- A mund ta shpjegojë grupi rrugëtimin e një kërkese pa lexuar përmendësh kodin?

Përgjigje: Resource kontrollon kontratën publike; testet vërtetojnë sjelljen;
middleware dhe Gate mbrojnë veprime të ndryshme. Kursi përfundon me projekt që nxënësi mund ta zgjerojë.

[Kthehu te programi i plotë](../README.md)
