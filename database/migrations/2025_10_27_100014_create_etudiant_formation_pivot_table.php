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
        Schema::create('etudiant_formation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('formation_id');
            $table->date('date_inscription')->useCurrent();
            $table->enum('statut', ['en_cours', 'termine', 'abandonne', 'suspendu'])->default('en_cours');
            $table->decimal('progression', 5, 2)->default(0); // Pourcentage de progression
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('etudiant_id')
                  ->references('id')
                  ->on('etudiants')
                  ->onDelete('cascade');

            $table->foreign('formation_id')
                  ->references('id_formation')
                  ->on('formations')
                  ->onDelete('cascade');

            // Index unique pour éviter les doublons
            $table->unique(['etudiant_id', 'formation_id']);
            
            // Index pour les recherches
            $table->index('etudiant_id');
            $table->index('formation_id');
            $table->index('statut');
            $table->index('date_inscription');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiant_formation');
    }
};
