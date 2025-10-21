<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // schedules managed by admin
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'admin_id')) {
                // schedules primary key is id_schedule
                $table->unsignedBigInteger('admin_id')->nullable()->after('id_schedule');
                $table->index('admin_id');
            }
        });

        // course_sessions belong to schedule
        Schema::table('course_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('course_sessions', 'schedule_id')) {
                // course_sessions uses standard id PK
                $table->unsignedBigInteger('schedule_id')->nullable()->after('id');
                $table->index('schedule_id');
            }
        });

        // add foreign keys
        Schema::table('schedules', function (Blueprint $table) {
            try { $table->foreign('admin_id')->references('id')->on('users')->onDelete('set null'); } catch (\Exception $e) {}
        });

        Schema::table('course_sessions', function (Blueprint $table) {
            try { $table->foreign('schedule_id')->references('id_schedule')->on('schedules')->onDelete('set null'); } catch (\Exception $e) {}
        });
    }

    public function down(): void
    {
        Schema::table('course_sessions', function (Blueprint $table) {
            try { $table->dropForeign(['schedule_id']); } catch (\Exception $e) {}
            try { $table->dropIndex(['schedule_id']); } catch (\Exception $e) {}
            try { $table->dropColumn('schedule_id'); } catch (\Exception $e) {}
        });

        Schema::table('schedules', function (Blueprint $table) {
            try { $table->dropForeign(['admin_id']); } catch (\Exception $e) {}
            try { $table->dropIndex(['admin_id']); } catch (\Exception $e) {}
            try { $table->dropColumn('admin_id'); } catch (\Exception $e) {}
        });
    }
};
