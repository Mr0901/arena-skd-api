<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuestionReportController;
use App\Http\Controllers\Admin\TryoutPackageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() && auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('admin.login');
});

Route::view('/privacy-policy', 'legal.privacy')->name('legal.privacy');
Route::view('/terms', 'legal.terms')->name('legal.terms');

Route::prefix('admin')->name('admin.')->group(function () {
    // Rute Tamu (Login Admin)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Rute Terproteksi Khusus Admin
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/', fn () => redirect()->route('admin.dashboard'));

        // CRUD Paket Tryout
        Route::resource('packages', TryoutPackageController::class)->except(['show']);

        // CRUD Bank Soal + QA Workflow
        Route::resource('questions', QuestionController::class)->except(['show']);
        Route::patch('/questions/{question}/verify', [QuestionController::class, 'verify'])->name('questions.verify');
        Route::patch('/questions/{question}/publish', [QuestionController::class, 'publish'])->name('questions.publish');
        Route::patch('/questions/{question}/draft', [QuestionController::class, 'draft'])->name('questions.draft');

        // Manajemen Tiket Laporan Soal
        Route::get('/reports', [QuestionReportController::class, 'index'])->name('reports.index');
        Route::patch('/reports/{report}/resolve', [QuestionReportController::class, 'resolve'])->name('reports.resolve');
        Route::patch('/reports/{report}/reopen', [QuestionReportController::class, 'reopen'])->name('reports.reopen');
    });
});
