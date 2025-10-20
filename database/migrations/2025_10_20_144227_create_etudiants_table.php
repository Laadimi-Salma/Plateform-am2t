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
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 150)->unique();
            $table->string('motDePasse');
            $table->string('CIN', 20)->unique();
            $table->string('telephone', 20)->nullable();
            $table->string('telephone_parent', 20)->nullable();
            $table->date('dateNaissance');
            $table->string('ville', 100)->nullable();
            $table->enum('statut', ['en_attente', 'validé', 'suspendu'])->default('en_attente');
            $table->dateTime('dateInscription')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
