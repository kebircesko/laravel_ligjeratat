<?php

use Illuminate\Database\Migrations\Migration;
// Blueprint → përdoret për kolonat e tabelës
use Illuminate\Database\Schema\Blueprint;
// Schema → krijon ose fshin tabela
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. e krijon tabelen UP
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
           $table->id();
           $table->string('name');
           $table->string('email');
        //    Text perdoret kur teksti është i gjatë, në këtë rast për mesazhin e studentit
           $table->text('message');
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * e fshin tabelen DOWN
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
