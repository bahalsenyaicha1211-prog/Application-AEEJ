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
        Schema::create('cotisations', function (Blueprint $table) {
            $table->id('idcotisation');
            $table->string('matricule');
            $table->unsignedBigInteger('idacti')->nullable();
            $table->unsignedBigInteger('type_cotisation_id')->nullable();
            $table->decimal('montant',10,2);
            $table->decimal('paye',10,2)->default(0);
            $table->decimal('reste',10,2)->default(0);
            $table->date('date_paye');
            $table->timestamps();

            $table->foreign('matricule')->references('matricule')->on('membres')->onDelete('cascade');
            $table->foreign('type_cotisation_id')->references('id')->on('type_cotisations')->onDelete('cascade');
            $table->foreign('idacti')->references('idacti')->on('activites')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotisations');
    }
};
