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
        Schema::create('requests', function (Blueprint $table) {
            $table->bigIncrements('id_demande');
            $table->enum('type', ['attestation', 'relevé', 'certificat', 'autre']);
            $table->text('description');
            $table->dateTime('dateDemande');
            $table->enum('statut', ['en_attente', 'en_traitement', 'approuvée', 'refusée'])->default('en_attente');
            $table->dateTime('dateTraitement')->nullable();
            $table->string('documentPath')->nullable();
            $table->text('motif_refus')->nullable();
            $table->timestamps();
            
            // $table->foreign('étudiant_id')
            //       ->references('id_étudiant')
            //       ->on('students')
            //       ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
