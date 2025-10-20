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
        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id_notification');
            $table->bigInteger('destinataire_id');
            $table->enum('typeDestinataire', ['admin', 'formateur', 'étudiant']);
            $table->string('titre', 200);
            $table->text('message');
            $table->dateTime('dateEnvoi')->default(now());
            $table->boolean('lu')->default(false);
            $table->enum('priorité', ['normale', 'urgente'])->default('normale');
            $table->enum('type_notification', ['info', 'alerte', 'rappel', 'validation'])->default('info');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
