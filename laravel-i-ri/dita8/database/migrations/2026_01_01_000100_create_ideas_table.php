<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // up krijon strukturën e tabelës kur ekzekutojmë php artisan migrate.
    public function up(): void
    {
        Schema::create('ideas', function (Blueprint $table) {
            // Çelësi primar identifikon në mënyrë unike secilën ide.
            $table->id();
            // Foreign key kërkon që kategoria të ekzistojë në tabelën categories.
            $table->foreignId('category_id')->constrained();
            // Ideja ka një pronar; cascadeOnDelete i fshin idetë nëse fshihet ai përdorues.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->text('description');
            // Krijon created_at dhe updated_at, që Eloquent i plotëson automatikisht.
            $table->timestamps();
        });
    }

    // down e kthen migration mbrapsht; fshirja e tabelës i humb edhe të dhënat e saj.
    public function down(): void
    {
        Schema::dropIfExists('ideas');
    }
};
