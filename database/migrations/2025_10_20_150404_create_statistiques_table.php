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
        Schema::create('statistiques', function (Blueprint $table) {
            $table->bigIncrements('id_rapport');
            $table->string('type_rapport', 50);
            $table->date('periode_debut');
            $table->date('periode_fin');
            $table->integer('nbEtudiants')->default(0);
            $table->integer('nbNouveauxEtudiants')->default(0);
            $table->integer('nbEtudiantsActifs')->default(0);
            $table->integer('nbEtudiantsDiplomes')->default(0);
            $table->integer('nbFormateurs')->default(0);
            $table->integer('nbFormations')->default(0);
            $table->integer('nbGroupes')->default(0);
            $table->integer('nbExamens')->default(0);
            $table->decimal('tauxPresence', 5, 2)->default(0.00);
            $table->decimal('tauxAbsence', 5, 2)->default(0.00);
            $table->decimal('moyenneGenerale', 5, 2)->default(0.00);
            $table->decimal('revenus', 12, 2)->default(0.00);
            $table->decimal('paiementsEnAttente', 12, 2)->default(0.00);
            $table->decimal('paiementsRecus', 12, 2)->default(0.00);
            $table->decimal('tauxRecouvrement', 5, 2)->default(0.00);
            $table->timestamp('date_generation')->useCurrent();
            $table->unsignedBigInteger('genere_par_id')->nullable();
            $table->string('genere_par_nom', 200)->nullable();
            $table->string('fichier_excel_path', 255)->nullable();
            $table->enum('statut', ['en_cours', 'termine', 'archive'])->default('termine');
            $table->timestamps();

            // Foreign key
            $table->foreign('genere_par_id')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('genere_par_id');
            $table->index('type_rapport');
            $table->index(['periode_debut', 'periode_fin']);
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistiques');
    }
};
