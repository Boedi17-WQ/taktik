<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes — UMKM AI BI
|--------------------------------------------------------------------------
*/

// ── Root Redirect ──────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('dashboard'));

// ── Auth Routes ────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Authenticated App Shell ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Categories
    Route::resource('categories', \App\Http\Controllers\CategoryController::class)->except(['show']);

    // Products
    Route::resource('products', \App\Http\Controllers\ProductController::class);

    // Customers
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);

    // Sales
    Route::resource('sales', \App\Http\Controllers\SaleController::class)->except(['edit', 'update', 'destroy']);

    // Analytics
    Route::get('/analytics',            [\App\Http\Controllers\SalesAnalyticsController::class, 'index'])->name('analytics.index');

    // Behavior Analysis
    Route::get('/behavior', [\App\Http\Controllers\BehaviorAnalysisController::class, 'index'])->name('behavior.index');

    // Business Decision Engine
    Route::get('/decisions', [\App\Http\Controllers\DecisionEngineController::class, 'index'])->name('decisions.index');

    // Recommendations (Phase 8 AI)
    Route::get('/recommendations', [\App\Http\Controllers\AiRecommendationController::class, 'index'])->name('recommendations.index');
    Route::post('/recommendations/generate', [\App\Http\Controllers\AiRecommendationController::class, 'generate'])->name('recommendations.generate');
    Route::post('/recommendations/reset', [\App\Http\Controllers\AiRecommendationController::class, 'reset'])->name('recommendations.reset');

    // Reports (Phase 9 Modul Laporan)
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [\App\Http\Controllers\ReportController::class, 'exportCsv'])->name('reports.export-csv');
    Route::get('/reports/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportPdf'])->name('reports.export-pdf');

    // Settings
    Route::get('/settings',             fn () => view('pages.placeholder', ['module' => 'Pengaturan']))->name('settings.index');
});
