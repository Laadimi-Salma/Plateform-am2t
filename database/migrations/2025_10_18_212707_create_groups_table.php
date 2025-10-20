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
        Schema::create('groups', function (Blueprint $table) {
            $table->bigIncrements('id_groupe');
            $table->string('nomGroupe', 100);
            $table->unsignedBigInteger('formation_id');
            $table->integer('capacitéMax')->default(25);
            $table->dateTime('dateCreation');
            $table->string('salle_principale')->nullable();
            $table->enum('statut', ['actif', 'complet', 'cloturé'])->default('actif');
            $table->timestamps();
            
            $table->foreign('formation_id')
                  ->references('id_formation')
                  ->on('formations')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
