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
        Schema::table('formateurs', function (Blueprint $table) {
            // Supprimer les colonnes redondantes (déjà dans users)
            if (Schema::hasColumn('formateurs', 'nom')) {
                $table->dropColumn('nom');
            }
            if (Schema::hasColumn('formateurs', 'prenom')) {
                $table->dropColumn('prenom');
            }
            if (Schema::hasColumn('formateurs', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('formateurs', 'motDePasse')) {
                $table->dropColumn('motDePasse');
            }
            if (Schema::hasColumn('formateurs', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
            if (Schema::hasColumn('formateurs', 'remember_token')) {
                $table->dropColumn('remember_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formateurs', function (Blueprint $table) {
            // Restaurer les colonnes si nécessaire
            $table->string('nom', 100)->nullable();
            $table->string('prenom', 100)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('motDePasse')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });
    }
};
