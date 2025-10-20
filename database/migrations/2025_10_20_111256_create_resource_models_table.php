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
        Schema::create('resource_models', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 200);
            $table->text('description')->nullable();
            $table->enum('type', ['document']);
            $table->string('fichier', 255);
            // $table->unsignedBigInteger('user_id');
            $table->dateTime('dateUpload')->nullable();
            $table->timestamps();
            
            // $table->foreign('user_id')
            // ->references('id')->on('formateurs')
            // ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_models');
    }
};
