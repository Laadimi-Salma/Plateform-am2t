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
        // Add missing foreign key for requests table
        Schema::table('requests', function (Blueprint $table) {
            $table->unsignedBigInteger('étudiant_id')->nullable()->after('id_demande');
            $table->foreign('étudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
        });

        // Add missing foreign key for notifications table
        Schema::table('notifications', function (Blueprint $table) {
            $table->foreign('destinataire_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Add missing foreign key for schedules table
        Schema::table('schedules', function (Blueprint $table) {
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('cascade');
        });

        // Add missing foreign key for courses table
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedBigInteger('module_id')->nullable()->after('id');
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add missing foreign key for exams table
        Schema::table('exams', function (Blueprint $table) {
            $table->unsignedBigInteger('module_id')->nullable()->after('id');
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add missing foreign key for exercises table
        Schema::table('exercises', function (Blueprint $table) {
            $table->unsignedBigInteger('module_id')->nullable()->after('id');
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add missing foreign key for grades table
        Schema::table('grades', function (Blueprint $table) {
            $table->unsignedBigInteger('etudiant_id')->nullable()->after('id');
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
        });

        // Add missing foreign key for course_sessions table
        Schema::table('course_sessions', function (Blueprint $table) {
            $table->unsignedBigInteger('module_id')->nullable()->after('id');
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add missing foreign key for absences table
        Schema::table('absences', function (Blueprint $table) {
            $table->unsignedBigInteger('etudiant_id')->nullable()->after('id');
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
        });

        // Add missing foreign key for resource_models table
        Schema::table('resource_models', function (Blueprint $table) {
            $table->unsignedBigInteger('module_id')->nullable()->after('id');
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign keys in reverse order
        Schema::table('resource_models', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
            $table->dropColumn('module_id');
        });

        Schema::table('absences', function (Blueprint $table) {
            $table->dropForeign(['etudiant_id']);
            $table->dropColumn('etudiant_id');
        });

        Schema::table('course_sessions', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
            $table->dropColumn('module_id');
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->dropForeign(['etudiant_id']);
            $table->dropColumn('etudiant_id');
        });

        Schema::table('exercises', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
            $table->dropColumn('module_id');
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
            $table->dropColumn('module_id');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
            $table->dropColumn('module_id');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['destinataire_id']);
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['étudiant_id']);
            $table->dropColumn('étudiant_id');
        });
    }
};