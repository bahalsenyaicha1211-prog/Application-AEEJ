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
    Schema::create('type_cotisations', function (Blueprint $table) {
        $table->id(); // identifiant principal
        $table->string('nom'); // nom du type de cotisation
        $table->unsignedBigInteger('idacti'); // référence activité
        $table->decimal('montant', 10,2); // montant
        $table->timestamps();

        $table->foreign('idacti')->references('idacti')->on('activites')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('type_cotisations');
}


};
