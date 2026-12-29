<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultats', function (Blueprint $table) {
            $table->id('id_resultat');
            $table->string('valeur', 100);
            $table->string('unite', 50)->nullable();
            $table->string('valeur_reference', 100)->nullable();
            $table->dateTime('date_resultat');
            $table->text('observation')->nullable();
            $table->unsignedBigInteger('id_detail');
            $table->timestamps();

            $table->foreign('id_detail')
                ->references('id_detail')
                ->on('details_demandes')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultats');
    }
};