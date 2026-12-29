<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prelevements', function (Blueprint $table) {
            $table->id('id_prelevement');
            $table->dateTime('date_prelevement');
            $table->string('type_echantillon', 100);
            $table->enum('statut', ['En attente', 'Effectue', 'Non conforme'])->default('Effectue');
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
        Schema::dropIfExists('prelevements');
    }
};