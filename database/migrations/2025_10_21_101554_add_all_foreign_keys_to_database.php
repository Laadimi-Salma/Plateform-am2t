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
        // Add foreign key for etudiants table
        try {
            Schema::table('etudiants', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for formateurs table
        try {
            Schema::table('formateurs', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for groups table
        try {
            Schema::table('groups', function (Blueprint $table) {
                $table->foreign('formation_id')->references('id_formation')->on('formations')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for modules table
        try {
            Schema::table('modules', function (Blueprint $table) {
                $table->foreign('formation_id')->references('id_formation')->on('formations')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for schedules table
        try {
            Schema::table('schedules', function (Blueprint $table) {
                $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for courses table
        try {
            Schema::table('courses', function (Blueprint $table) {
                $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for exams table
        try {
            Schema::table('exams', function (Blueprint $table) {
                $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for exercises table
        try {
            Schema::table('exercises', function (Blueprint $table) {
                $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for grades table
        try {
            Schema::table('grades', function (Blueprint $table) {
                $table->foreign('exam_id')->references('id')->on('exams')->onDelete('set null');
                $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for course_sessions table
        try {
            Schema::table('course_sessions', function (Blueprint $table) {
                $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for absences table
        try {
            Schema::table('absences', function (Blueprint $table) {
                $table->foreign('session_id')->references('id')->on('course_sessions')->onDelete('set null');
                $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for resource_models table
        try {
            Schema::table('resource_models', function (Blueprint $table) {
                $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for payments table
        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
                $table->foreign('formation_id')->references('id_formation')->on('formations')->onDelete('set null');
                $table->foreign('assistant_id')->references('id')->on('users')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for propositions table
        try {
            Schema::table('propositions', function (Blueprint $table) {
                $table->foreign('propose_par_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('valide_par_id')->references('id')->on('users')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for requests table
        try {
            Schema::table('requests', function (Blueprint $table) {
                $table->foreign('étudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for notifications table
        try {
            Schema::table('notifications', function (Blueprint $table) {
                $table->foreign('destinataire_id')->references('id')->on('users')->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // Add foreign key for statistiques table
        try {
            Schema::table('statistiques', function (Blueprint $table) {
                $table->foreign('genere_par_id')->references('id')->on('users')->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // Add foreign key for sessions table
        try {
            Schema::table('sessions', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        } catch (\Exception $e) {}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign keys in reverse order (wrapped in try/catch to be resilient)
        try {
            Schema::table('sessions', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('statistiques', function (Blueprint $table) {
                $table->dropForeign(['genere_par_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropForeign(['destinataire_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('requests', function (Blueprint $table) {
                $table->dropForeign(['étudiant_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('propositions', function (Blueprint $table) {
                $table->dropForeign(['propose_par_id']);
                $table->dropForeign(['valide_par_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropForeign(['etudiant_id']);
                $table->dropForeign(['formation_id']);
                $table->dropForeign(['assistant_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('resource_models', function (Blueprint $table) {
                $table->dropForeign(['module_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('absences', function (Blueprint $table) {
                $table->dropForeign(['session_id']);
                $table->dropForeign(['etudiant_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('course_sessions', function (Blueprint $table) {
                $table->dropForeign(['module_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('grades', function (Blueprint $table) {
                $table->dropForeign(['exam_id']);
                $table->dropForeign(['etudiant_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('exercises', function (Blueprint $table) {
                $table->dropForeign(['module_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('exams', function (Blueprint $table) {
                $table->dropForeign(['module_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropForeign(['module_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('schedules', function (Blueprint $table) {
                $table->dropForeign(['module_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('modules', function (Blueprint $table) {
                $table->dropForeign(['formation_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('groups', function (Blueprint $table) {
                $table->dropForeign(['formation_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('formateurs', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('etudiants', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        } catch (\Exception $e) {}
    }
};