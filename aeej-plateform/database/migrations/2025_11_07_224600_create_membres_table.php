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
        Schema::create('membres', function (Blueprint $table) {
            $table->string('matricule')->primary();
            $table->string('nom');
            $table->string('prenom');
            $table->enum('sexe',['M','F']);
            //Créer les colonnes pour les clés étrangères
            $table->unsignedBigInteger('iddep');
            $table->year('promotion');
            $table->string('adresse');
            $table->string('telephone',20);
            $table->string('email')->unique();
            //Créer les colonnes pour les clés étrangères
            $table->unsignedBigInteger('idpays');
           
            $table->timestamps();

            //Les conraintes de clés étrangères
            $table->foreign('iddep')->references('iddep')->on('departements')->onDelete('cascade');
            $table->foreign('idpays')->references('idpays')->on('pays')->onDelete('cascade');

        
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
