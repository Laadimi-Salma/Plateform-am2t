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
        Schema::create('propositions', function (Blueprint $table) {
            $table->bigIncrements('id_proposition');
            $table->enum('type_action', ['ajout', 'modification', 'suppression']);
            $table->string('entite_cible', 50);
            $table->json('donnees_proposees');
            $table->unsignedBigInteger('propose_par_id');
            $table->string('propose_par_nom', 200)->nullable();
            $table->unsignedBigInteger('valide_par_id')->nullable();
            $table->enum('statut', ['en_attente', 'validee', 'rejetee'])->default('en_attente');
            $table->text('motif_rejet')->nullable();
            $table->timestamp('date_proposition')->useCurrent();
            $table->timestamp('date_traitement')->nullable();
            $table->enum('priorite', ['normale', 'urgente'])->default('normale');
            $table->timestamps();

            // Foreign keys
            $table->foreign('propose_par_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('valide_par_id')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('propose_par_id');
            $table->index('valide_par_id');
            $table->index('statut');
            $table->index(['type_action', 'entite_cible']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propositions');
    }
};
