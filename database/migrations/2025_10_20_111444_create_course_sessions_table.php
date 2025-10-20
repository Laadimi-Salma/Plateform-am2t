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
        Schema::create('course_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 200);
            $table->integer('duree');
            // $table->unsignedBigInteger('module_id');
            // $table->unsignedBigInteger('formateur_id');
            $table->string('salle', 100)->nullable();
            $table->timestamps();
            
            // $table->foreign('module_id')
            // ->references('id')->on('modules')
            // ->onDelete('cascade');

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
        Schema::dropIfExists('course_sessions');
    }
};
