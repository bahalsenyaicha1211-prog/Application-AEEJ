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
        Schema::create('bureaux', function (Blueprint $table) {
            $table->id('idposte');
            $table->string('matricule');
            $table->string('poste');
            $table->timestamps();
            $table->year('annee_fonction')->nullable();
            $table->index('poste');


           $table->foreign('matricule')->references('matricule')->on('membres')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bureaux');
    }
};
