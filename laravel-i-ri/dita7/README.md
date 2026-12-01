# Dita 7 — Kategori, kërkim dhe faqezim

## Synimi

Të lidhësh dy tabela dhe të shfaqësh vetëm rezultatet që kërkon përdoruesi.
Rezultati: çdo ide ka kategori dhe lista ndahet në faqe me nga gjashtë ide.

## Para se të fillosh

Rikujto [ditën 6](../dita6/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 7.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. Pse kategori në tabelë më vete?

Një kategori ka shumë ide; një ide i përket një kategorie.
Ruajmë `category_id` te `ideas`, jo emrin e përsëritur në çdo rresht.
Foreign key garanton që ID-ja i referohet një kategorie ekzistuese.

Në checkpoint përdoret një databazë e re dhe migration e kategorive ekzekutohet para asaj të ideve.
Nëse po vazhdon mbi databazën e ditës 6, krijo migration të re që shton fillimisht
`category_id` nullable, cakto kategori për rreshtat ekzistues dhe pastaj, në një migration tjetër,
bëje të detyrueshme. Mos shto kolonë të detyrueshme pa trajtuar rreshtat e vjetër.
Për demonstrimin më të lehtë nise projektin e pavarur `dita7` me `composer run setup`.

## 2. Relacionet në modele

Në `Idea`:

```php
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
```

Në `Category`, `ideas(): HasMany` kthen `$this->hasMany(Idea::class)`.
Importet e tipeve janë në skedarët e plotë.
`$idea->category->name` e lexon emrin; `$category->ideas` e lexon koleksionin e ideve.

Forma e merr listën e kategorive nga controller. Select dërgon vetëm `category_id`.
Validimi `exists:categories,id` e refuzon një kategori të sajuar nga përdoruesi.

## 3. Kërkimi është GET

Forma e kërkimit dërgon `?q=robot` te `/`. URL mund të ruhet ose të ndahet.
Controller e validon kërkimin dhe pastaj ndërton query:

```php
$query = Idea::with('category');
if (filled($data['q'] ?? null)) {
    $query->where('title', 'like', '%'.$data['q'].'%');
}
$ideas = $query->latest('id')->paginate(6)->withQueryString();
```

`$data` del nga validimi i `q` si string opsional deri në 100 karaktere.
Query Builder përdor lidhje parametrash për vlerën; nuk ndërtojmë SQL duke bashkuar input me kod SQL.
Në LIKE, `%` dhe `_` janë wildcard; në këtë shembull kërkimi i lejon ato.

## 4. Eager loading dhe pagination

`with('category')` i merr kategoritë bashkë me listën. Pa të, leximi i kategorisë për çdo
kartë mund të krijojë një query shtesë për çdo ide: problemi N+1.
`paginate(6)` kthen gjashtë rezultate për faqe dhe metadata për faqet.
`withQueryString()` mban `q` kur kalojmë në faqen tjetër.
Në Blade, `{{ $ideas->links() }}` vizaton lidhjet.

Seeders krijojnë tri kategori dhe dy ide. Për ta parë faqëzimin shto së paku shtatë ide.
Linket punojnë me CSS-në e thjeshtë të projektit; nuk kërkohet Tailwind.
`latest('id')` rendit në mënyrë të qëndrueshme edhe kur dy ide krijohen në të njëjtën sekondë.

## Punë e pavarur

1. Shto shtatë ide dhe provo faqen 2.
2. Kërko një fjalë që ekziston dhe një që nuk ekziston.
3. Kërko një fjalë me më shumë se gjashtë rezultate dhe kontrollo që `q` mbetet në URL në faqen 2.
4. Ndrysho kategorinë e një ideje dhe kontrollo kartën.

**Sfidë:** Shto filtër sipas kategorisë. Valido ID-në dhe ruaje filtrin gjatë faqëzimit.

## Kontrolli i kuptimit

- A lidhet çdo ide me një kategori reale?
- A humbet kërkimi gjatë kalimit në faqen 2?
- Pse përdorim `with('category')`?

Përgjigje: foreign key dhe `exists` mbrojnë lidhjen; `withQueryString` mban filtrat;
eager loading shmang pyetjet shtesë për secilën kartë.

[Kthehu te programi i plotë](../README.md) · [Dita 8](../dita8/README.md)
