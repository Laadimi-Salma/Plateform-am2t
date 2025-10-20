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
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 200);
            $table->text('description')->nullable();
            $table->enum('type', ['QCM', 'question_ouverte', 'exercice_pratique', 'projet']);
            $table->integer('tempsLimite')->nullable();
            // $table->unsignedBigInteger('module_id')->nullable();
            // $table->unsignedBigInteger('formateur_id');
            $table->timestamps();
            
            // $table->foreign('module_id')
            // ->references('id')->on('modules')
            // ->onDelete('set null');

            // $table->foreign('formateur_id')
            // ->references('id')->on('formateurs')
            // ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
