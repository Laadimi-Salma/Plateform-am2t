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
        Schema::table('etudiants', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Add foreign key for formateurs table
        Schema::table('formateurs', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Add foreign key for groups table
        Schema::table('groups', function (Blueprint $table) {
            $table->foreign('formation_id')->references('id_formation')->on('formations')->onDelete('cascade');
        });

        // Add foreign key for modules table
        Schema::table('modules', function (Blueprint $table) {
            $table->foreign('formation_id')->references('id_formation')->on('formations')->onDelete('cascade');
        });

        // Add foreign key for schedules table
        Schema::table('schedules', function (Blueprint $table) {
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('cascade');
        });

        // Add foreign key for courses table
        Schema::table('courses', function (Blueprint $table) {
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add foreign key for exams table
        Schema::table('exams', function (Blueprint $table) {
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add foreign key for exercises table
        Schema::table('exercises', function (Blueprint $table) {
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add foreign key for grades table
        Schema::table('grades', function (Blueprint $table) {
            $table->foreign('exam_id')->references('id')->on('exams')->onDelete('set null');
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
        });

        // Add foreign key for course_sessions table
        Schema::table('course_sessions', function (Blueprint $table) {
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add foreign key for absences table
        Schema::table('absences', function (Blueprint $table) {
            $table->foreign('session_id')->references('id')->on('course_sessions')->onDelete('set null');
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
        });

        // Add foreign key for resource_models table
        Schema::table('resource_models', function (Blueprint $table) {
            $table->foreign('module_id')->references('id_module')->on('modules')->onDelete('set null');
        });

        // Add foreign key for payments table
        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
            $table->foreign('formation_id')->references('id_formation')->on('formations')->onDelete('set null');
            $table->foreign('assistant_id')->references('id')->on('users')->onDelete('set null');
        });

        // Add foreign key for propositions table
        Schema::table('propositions', function (Blueprint $table) {
            $table->foreign('propose_par_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('valide_par_id')->references('id')->on('users')->onDelete('set null');
        });

        // Add foreign key for requests table
        Schema::table('requests', function (Blueprint $table) {
            $table->foreign('étudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
        });

        // Add foreign key for notifications table
        Schema::table('notifications', function (Blueprint $table) {
            $table->foreign('destinataire_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Add foreign key for statistiques table
        Schema::table('statistiques', function (Blueprint $table) {
            $table->foreign('genere_par_id')->references('id')->on('users')->onDelete('set null');
        });

        // Add foreign key for sessions table
        Schema::table('sessions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign keys in reverse order
        Schema::table('sessions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('statistiques', function (Blueprint $table) {
            $table->dropForeign(['genere_par_id']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['destinataire_id']);
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['étudiant_id']);
        });

        Schema::table('propositions', function (Blueprint $table) {
            $table->dropForeign(['propose_par_id']);
            $table->dropForeign(['valide_par_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['etudiant_id']);
            $table->dropForeign(['formation_id']);
            $table->dropForeign(['assistant_id']);
        });

        Schema::table('resource_models', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        Schema::table('absences', function (Blueprint $table) {
            $table->dropForeign(['session_id']);
            $table->dropForeign(['etudiant_id']);
        });

        Schema::table('course_sessions', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->dropForeign(['exam_id']);
            $table->dropForeign(['etudiant_id']);
        });

        Schema::table('exercises', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->dropForeign(['formation_id']);
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeign(['formation_id']);
        });

        Schema::table('formateurs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('etudiants', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};