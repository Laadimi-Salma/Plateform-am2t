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
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('id_paiement');
            $table->unsignedBigInteger('etudiant_id');
            $table->string('etudiant_nom', 200);
            $table->unsignedBigInteger('formation_id')->nullable();
            $table->string('formation_nom', 200)->nullable();
            $table->decimal('montant_total', 10, 2);
            $table->decimal('montant_paye', 10, 2);
            $table->decimal('montant_restant', 10, 2);
            $table->decimal('montant_restant_payable', 10, 2);
            $table->timestamp('date_paiement')->useCurrent();
            $table->string('recu_numero', 50)->unique();
            $table->unsignedBigInteger('assistant_id')->nullable();
            $table->string('assistant_nom', 200)->nullable();
            $table->text('commentaire')->nullable();
            $table->date('date_echeance')->nullable();
            $table->integer('nombre_tranches')->default(1);
            $table->integer('tranche_actuelle')->default(1);
            $table->enum('peut_payer_restant', ['oui', 'non'])->default('non');
            $table->timestamps();

            // Foreign keys
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
            $table->foreign('formation_id')->references('id_formation')->on('formations')->onDelete('set null');
            $table->foreign('assistant_id')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('etudiant_id');
            $table->index('formation_id');
            $table->index('assistant_id');
            $table->index('recu_numero');
            $table->index('date_paiement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
