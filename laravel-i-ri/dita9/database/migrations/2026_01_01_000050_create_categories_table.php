<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Kategoritë krijohen para ideve, sepse ideas do t’i referohet kësaj tabele.
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // unique pengon ruajtjen e dy kategorive me të njëjtin emër.
            $table->string('name')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
