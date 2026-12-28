# Detyra e klasës – Formulari i kontaktit

Krijo faqen `/kontakt` me fushat **emri**, **emaili**, **tema** dhe **mesazhi**.

Rregullat:
- të gjitha fushat janë të detyrueshme
- emaili duhet të jetë i vlefshëm
- mesazhi duhet të ketë së paku 10 karaktere

Mesazhet e gabimit duhet të jenë në shqip. Mesazhi i dërguar ruhet në databazë dhe shfaqet në listë poshtë formularit.

Hapat (njëjtë si te regjistrimi):
1. `php artisan make:model Message -m`: shto kolonat, pastaj `php artisan migrate`
2. `php artisan make:controller MessageController`: metodat `create()` dhe `store()`
3. Dy route në `routes/web.php`: `GET /kontakt` dhe `POST /kontakt`
4. View `contact.blade.php` me `@csrf`, `old()` dhe `@error`
