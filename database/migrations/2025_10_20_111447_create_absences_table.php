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
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->boolean('justifiee')->default(false);
            $table->string('justif_fichier', 255)->nullable();
            // $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('session_id')->nullable();
            // $table->unsignedBigInteger('formateur_id');
            $table->timestamps();
            
            // $table->foreign('student_id')
            // ->references('id')->on('students')
            // ->onDelete('cascade');

            $table->foreign('session_id')
            ->references('id')->on('course_sessions')
            ->onDelete('set null');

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
        Schema::dropIfExists('absences');
    }
};
