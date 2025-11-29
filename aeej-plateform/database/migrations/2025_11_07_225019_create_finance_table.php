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
        Schema::create('finances', function (Blueprint $table) {
            $table->id('idfinance');
            $table->unsignedBigInteger('idacti');
            $table->decimal('montant',10,2);
            $table->date('dateFinancement');
            $table->timestamps();
            
            $table->foreign('idacti')->references('idacti')->on('activites')->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');

    }
};
