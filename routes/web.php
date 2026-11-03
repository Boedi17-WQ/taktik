<?php

use App\Http\Controllers\AiRecommendationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BehaviorAnalysisController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\DecisionEngineController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SalesAnalyticsController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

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
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Products
    Route::resource('products', ProductController::class);

    // Customers
    Route::resource('customers', CustomerController::class);

    // Sales
    Route::resource('sales', SaleController::class)->except(['edit', 'update', 'destroy']);

    // Buku Kasbon / Piutang Pelanggan
    Route::get('/debts', [DebtController::class, 'index'])->name('debts.index');
    Route::get('/debts/{sale}', [DebtController::class, 'show'])->name('debts.show');
    Route::post('/debts/{sale}/payments', [DebtController::class, 'storePayment'])->name('debts.payments.store');

    // Analytics
    Route::get('/analytics', [SalesAnalyticsController::class, 'index'])->name('analytics.index');

    // Behavior Analysis
    Route::get('/behavior', [BehaviorAnalysisController::class, 'index'])->name('behavior.index');

    // Business Decision Engine
    Route::get('/decisions', [DecisionEngineController::class, 'index'])->name('decisions.index');

    // Recommendations (Phase 8 AI)
    Route::get('/recommendations', [AiRecommendationController::class, 'index'])->name('recommendations.index');
    Route::post('/recommendations/generate', [AiRecommendationController::class, 'generate'])->name('recommendations.generate');
    Route::post('/recommendations/reset', [AiRecommendationController::class, 'reset'])->name('recommendations.reset');

    // Reports (Phase 9 Modul Laporan)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/store', [SettingController::class, 'updateStore'])->name('settings.store.update');
    Route::put('/settings/preferences', [SettingController::class, 'updatePreferences'])->name('settings.preferences.update');
    Route::put('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings/password', [SettingController::class, 'updatePassword'])->name('settings.password.update');
    Route::post('/settings/clear-cache', [SettingController::class, 'clearCache'])->name('settings.clear-cache');

    // Help & Documentation Center
    Route::get('/help', [HelpController::class, 'index'])->name('help.index');
});
