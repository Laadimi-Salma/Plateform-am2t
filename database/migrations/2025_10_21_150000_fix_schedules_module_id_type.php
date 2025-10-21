<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('schedules') && Schema::hasColumn('schedules', 'module_id')) {
            // alter column to unsignedBigInteger
            DB::statement('ALTER TABLE `schedules` MODIFY `module_id` BIGINT UNSIGNED');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('schedules') && Schema::hasColumn('schedules', 'module_id')) {
            DB::statement('ALTER TABLE `schedules` MODIFY `module_id` VARCHAR(100)');
        }
    }
};
