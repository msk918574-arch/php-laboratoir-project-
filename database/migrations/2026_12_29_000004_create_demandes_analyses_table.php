<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_analyses', function (Blueprint $table) {
            $table->id('id_demande');
            $table->date('date_demande');
            $table->enum('statut', ['En attente', 'En cours', 'Terminee', 'Annulee'])->default('En attente');
            $table->unsignedBigInteger('id_patient');
            $table->unsignedBigInteger('id_medecin');
            $table->timestamps();

            $table->foreign('id_patient')
                ->references('id_patient')
                ->on('patients')
                ->onDelete('cascade');

            $table->foreign('id_medecin')
                ->references('id_medecin')
                ->on('medecins')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_analyses');
    }
};