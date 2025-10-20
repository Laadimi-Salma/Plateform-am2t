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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 200);
            $table->text('description')->nullable();
            // $table->unsignedBigInteger('formateur_id');
            // $table->unsignedBigInteger('module_id')->nullable();
            // $table->unsignedBigInteger('formation_id')->nullable();
            $table->string('support', 255)->nullable();
            $table->timestamps();
            
            // $table->foreign('formateur_id')
            // ->references('id')->on('formateurs')
            // ->onDelete('cascade');

            // $table->foreign('module_id')
            // ->references('id')->on('modules')
            // ->onDelete('set null');

            // $table->foreign('formation_id')
            // ->references('id')->on('formations')
            // ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
