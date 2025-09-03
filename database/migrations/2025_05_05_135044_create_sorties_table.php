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
        Schema::create('sorties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("article_id");
            $table->foreign("article_id")->references("id")->on("articles")->cascadeOnDelete();
            $table->integer("quantite_envoyee");
            $table->unsignedBigInteger("localisation_id");
            $table->foreign("localisation_id")->references("id")->on("localisations")->cascadeOnDelete();
            $table->date("date_de_sortie");
            $table->unsignedBigInteger("user_id");
            $table->foreign("user_id")->references("id")->on("users")->cascadeOnDelete();
            $table->unsignedBigInteger("employee_id");
            $table->foreign("employee_id")->references("id")->on("employees")->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sorties');
    }
};
