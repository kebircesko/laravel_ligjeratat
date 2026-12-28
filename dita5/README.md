# Dita 5 – Validimi i formularit + databaza

## 1. Kontrollo që i ke të instaluara
```bash
php -v          # PHP 8.2 ose më i ri
composer -V     # Composer
php -m | grep -i sqlite   # duhet të dalë pdo_sqlite
```
Nëse mungon SQLite (Ubuntu): `sudo apt install php-sqlite3`

## 2. Krijo projektin
```bash
composer create-project laravel/laravel dita5
cd dita5
```
Laravel e krijon vetë `database/database.sqlite` dhe e lidh në `.env` (`DB_CONNECTION=sqlite`).

## 3. Krijo file-at e mësimit
```bash
php artisan make:model Registration -m           # model + migration
php artisan make:controller RegistrationController
```
Pastaj shkruaj migration-in, model-in, controller-in, `routes/web.php` dhe `resources/views/registration.blade.php`.

## 4. Krijo tabelat dhe nise serverin
```bash
php artisan migrate
php artisan serve
```
Hape në browser: http://127.0.0.1:8000

## 5. Shiko të dhënat
```bash
php artisan tinker
>>> App\Models\Registration::all();
```

## Nëse diçka nuk punon
```bash
php artisan migrate:fresh   # fshin dhe rikrijon tabelat (fshihen të dhënat!)
php artisan optimize:clear  # pastron cache-in
```
