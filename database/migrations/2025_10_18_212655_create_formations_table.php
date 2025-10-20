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
        Schema::create('formations', function (Blueprint $table) {
            $table->bigIncrements('id_formation');
            $table->string('nomFormation', 150);
            $table->text('description')->nullable();
            $table->integer('durée');
            $table->decimal('tarif', 10, 2);
            $table->dateTime('dateCreation')->default(now());
            $table->string('niveau', 100)->default('Débutant');
            $table->string('image')->nullable();
            $table->string('categorie')->nullable();
            $table->integer('nombre_places')->default(20);
            $table->boolean('certificat')->default(true);
            $table->enum('mode', ['presentiel', 'en_ligne', 'hybride'])->default('presentiel');
            $table->enum('statut', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
