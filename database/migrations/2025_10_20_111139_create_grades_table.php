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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->decimal('note', 5, 2);
            $table->dateTime('dateEvaluation');
            // $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('exam_id')->nullable();
            // $table->unsignedBigInteger('formation_id')->nullable();
            // $table->unsignedBigInteger('module_id')->nullable();
            // $table->unsignedBigInteger('formateur_id');
            $table->timestamps();
            
            // $table->foreign('student_id')
            // ->references('id')->on('students')
            // ->onDelete('cascade');

            $table->foreign('exam_id')
            ->references('id')->on('exams')
            ->onDelete('set null');

            // $table->foreign('formation_id')
            // ->references('id')->on('formations')
            // ->onDelete('set null');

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
        Schema::dropIfExists('grades');
    }
};
