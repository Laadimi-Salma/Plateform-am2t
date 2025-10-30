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
        Schema::create('formateur_module', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('formateur_id');
            $table->unsignedBigInteger('module_id');
            $table->date('date_affectation')->useCurrent();
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('formateur_id')
                  ->references('id')
                  ->on('formateurs')
                  ->onDelete('cascade');

            $table->foreign('module_id')
                  ->references('id_module')
                  ->on('modules')
                  ->onDelete('cascade');

            // Index unique pour éviter les doublons
            $table->unique(['formateur_id', 'module_id']);
            
            // Index pour les recherches
            $table->index('formateur_id');
            $table->index('module_id');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formateur_module');
    }
};
