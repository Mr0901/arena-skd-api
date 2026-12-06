<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\QuestionReportController;
use App\Http\Controllers\Api\TryoutPackageController;
use Illuminate\Support\Facades\Route;

$registerApiRoutes = function (): void {
    // Autentikasi Publik (stateless, tanpa middleware web / CSRF)
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    });

    // Endpoint Terproteksi Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        // Auth & Profil
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::match(['put', 'patch'], '/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::match(['put', 'patch'], '/profile/formasi', [ProfileController::class, 'updateFormasi'])->name('profile.formasi');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Dashboard & Paket Tryout
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/packages', [TryoutPackageController::class, 'index'])->name('packages.index');
        Route::get('/packages/{package}', [TryoutPackageController::class, 'show'])->name('packages.show');

        // CBT Engine (Simulasi Ujian, Latihan Kilat & Latihan Per Subtes)
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::post('/quick-practice/start', [ExamController::class, 'startQuickPractice'])->name('quick_practice.start');
            Route::post('/subtest/{category}/start', [ExamController::class, 'startSubtest'])->name('subtest.start');
            Route::post('/{package}/start', [ExamController::class, 'start'])->name('start');
            Route::get('/{session}/questions', [ExamController::class, 'questions'])->name('questions.alias');
            Route::get('/sessions/{session}/questions', [ExamController::class, 'questions'])->name('sessions.questions');
            Route::post('/sessions/{session}/answer', [ExamController::class, 'answer'])->name('sessions.answer');
            Route::post('/sessions/{session}/finish', [ExamController::class, 'finish'])->name('sessions.finish');
            Route::get('/sessions/{session}/review', [ExamController::class, 'review'])->name('sessions.review');
        });

        // Crowd-Verification (Lapor Soal Keliru)
        Route::post('/questions/{question}/report', [QuestionReportController::class, 'store'])->name('questions.report');
    });
};

// Prefix versi v1 sesuai RULES.md (/api/v1/...)
Route::prefix('v1')->name('v1.')->group($registerApiRoutes);

// Alias root /api/... sesuai kontrak endpoint Flutter (/api/exams/..., /api/questions/...)
Route::group([], $registerApiRoutes);
