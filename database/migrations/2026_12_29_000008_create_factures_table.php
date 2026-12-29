<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id('id_facture');
            $table->date('date_facture');
            $table->decimal('montant_total', 10, 2);
            $table->enum('statut_paiement', ['Non payee', 'Partielle', 'Payee'])->default('Non payee');
            $table->unsignedBigInteger('id_demande')->unique();
            $table->timestamps();

            $table->foreign('id_demande')
                ->references('id_demande')
                ->on('demandes_analyses')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};