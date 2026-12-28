# Dita 2 — Kalimi i të dhënave mes komponentëve Blade

Në këtë mësim ndërtojmë një faqe që paraqet emrin dhe pikët e secilit nxënës. **Props** janë vlerat që një komponent ia jep një komponenti tjetër.

`routes/web.php` → `index.blade.php` → `student-list` → `student-card`

## 1. Route-i i jep listën faqes

Kur hapim `/`, `Route::view()` e hap faqen `detyreklase/index.blade.php`. Lista është në `routes/web.php`. Çelësi `students` bëhet variabla `$students` në Blade dhe faqja ia kalon komponentit të listës:

```blade
<x-detyreklase::student-list :students="$students" />
```

Prefiksi `detyreklase::` e drejton Laravel-in te folderi `detyreklase`.

## 2. Lista ia jep emrin dhe pikët kartës

Te `detyreklase/components/student-list.blade.php`, `@props(['students'])` pranon listën. `@forelse` krijon një kartë për secilin nxënës dhe `@empty` shfaq një mesazh kur lista është boshe.

```blade
<x-detyreklase::student-card :name="$student['name']" :points="$student['points']" />
```

Dy pikat para `name` dhe `points` i tregojnë Blade-it t’i lexojë vlerat si shprehje PHP.

## 3. Karta i shfaq vlerat

Te `detyreklase/components/student-card.blade.php`, `@props` pranon vlerat dhe `{{ }}` i shfaq në faqe.

```blade
@props(['name', 'points'])

<article>
    <h2>{{ $name }}</h2>
    <p>Pikët: {{ $points }}</p>
</article>
```

## Ekzekutimi

Nga folderi `laravel-i-ri/dita2`, ekzekuto `php artisan serve` dhe hape [faqen kryesore](http://127.0.0.1:8000). Ndryshoji pikët e Artës në `routes/web.php` dhe rifresko faqen për ta parë vlerën e re në kartë.

[Programi i plotë](../README.md) · [Dita 3](../dita3/README.md)
