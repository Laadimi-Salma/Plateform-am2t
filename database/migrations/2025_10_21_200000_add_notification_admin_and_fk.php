<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // add destinataire_user_id and admin_id and indexes
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'destinataire_user_id')) {
                $table->unsignedBigInteger('destinataire_user_id')->nullable()->after('destinataire_id');
                $table->index('destinataire_user_id');
            }
            if (!Schema::hasColumn('notifications', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('destinataire_user_id');
                $table->index('admin_id');
            }
        });

        // copy existing destinataire_id values into destinataire_user_id
        try {
            DB::statement('UPDATE `notifications` SET `destinataire_user_id` = `destinataire_id` WHERE `destinataire_user_id` IS NULL');
        } catch (\Exception $e) {
            // ignore
        }

        // add foreign keys
        Schema::table('notifications', function (Blueprint $table) {
            try {
                $table->foreign('destinataire_user_id')->references('id')->on('users')->onDelete('cascade');
            } catch (\Exception $e) {}
            try {
                $table->foreign('admin_id')->references('id')->on('users')->onDelete('set null');
            } catch (\Exception $e) {}
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            try { $table->dropForeign(['admin_id']); } catch (\Exception $e) {}
            try { $table->dropForeign(['destinataire_user_id']); } catch (\Exception $e) {}
            try { $table->dropIndex(['admin_id']); } catch (\Exception $e) {}
            try { $table->dropIndex(['destinataire_user_id']); } catch (\Exception $e) {}
            try { $table->dropColumn('admin_id'); } catch (\Exception $e) {}
            try { $table->dropColumn('destinataire_user_id'); } catch (\Exception $e) {}
        });
    }
};
