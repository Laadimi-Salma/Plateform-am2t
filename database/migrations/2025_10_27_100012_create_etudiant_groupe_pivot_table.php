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
        Schema::create('etudiant_groupe', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('groupe_id');
            $table->date('date_inscription')->useCurrent();
            $table->enum('statut', ['actif', 'inactif', 'termine'])->default('actif');
            $table->timestamps();

            // Foreign keys
            $table->foreign('etudiant_id')
                  ->references('id')
                  ->on('etudiants')
                  ->onDelete('cascade');

            $table->foreign('groupe_id')
                  ->references('id_groupe')
                  ->on('groups')
                  ->onDelete('cascade');

            // Index unique pour éviter les doublons
            $table->unique(['etudiant_id', 'groupe_id']);
            
            // Index pour les recherches
            $table->index('etudiant_id');
            $table->index('groupe_id');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiant_groupe');
    }
};
