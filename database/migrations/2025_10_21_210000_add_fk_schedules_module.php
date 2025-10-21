<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('schedules') && Schema::hasTable('modules') && Schema::hasColumn('schedules', 'module_id')) {
            Schema::table('schedules', function (Blueprint $table) {
                try {
                    $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('cascade');
                } catch (\Exception $e) {
                    // ignore if fk exists or cannot be created
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('schedules') && Schema::hasColumn('schedules', 'module_id')) {
            Schema::table('schedules', function (Blueprint $table) {
                try { $table->dropForeign(['module_id']); } catch (\Exception $e) {}
            });
        }
    }
};
