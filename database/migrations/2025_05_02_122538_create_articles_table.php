<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string("nom");
            $table->string("reference")->unique();
            $table->string("nombre_de_serie")->unique();
            $table->date("date_d_achat");
            $table->string("marque")->nullable();
            $table->string("model")->nullable();
            $table->decimal('prix_d_achat', 10, 2)->nullable();
            $table->string("image")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
