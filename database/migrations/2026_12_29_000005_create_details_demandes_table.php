<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('details_demandes', function (Blueprint $table) {
            $table->id('id_detail');
            $table->enum('statut', ['En attente', 'Preleve', 'Termine'])->default('En attente');
            $table->unsignedBigInteger('id_demande');
            $table->unsignedBigInteger('id_analyse');
            $table->timestamps();

            $table->foreign('id_demande')
                ->references('id_demande')
                ->on('demandes_analyses')
                ->onDelete('cascade');

            $table->foreign('id_analyse')
                ->references('id_analyse')
                ->on('analyses')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('details_demandes');
    }
};