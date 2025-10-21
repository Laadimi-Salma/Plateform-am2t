<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseSessionController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropositionController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resource routes for application entities

    Route::resource('absences', AbsenceController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('course-sessions', CourseSessionController::class);
    Route::resource('exercises', ExerciseController::class);
    Route::resource('exams', ExamController::class);
    Route::resource('grades', GradeController::class);
    Route::resource('resources', ResourceController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('propositions', PropositionController::class);
    Route::resource('statistiques', StatistiqueController::class);
    Route::resource('formations', FormationController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('modules', ModuleController::class);
    Route::resource('notifications', NotificationController::class);
    Route::resource('requests', RequestController::class);
    Route::resource('schedules', ScheduleController::class);
    Route::resource('etudiants', EtudiantController::class);
    Route::resource('formateurs', FormateurController::class);
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
