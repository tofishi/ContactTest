<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SageController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;




Route::middleware('guest')->group(function () {


// ================== AUTH ROUTES ==================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/submit-form', [AuthController::class, 'verifyUser'])->name('form.submit');

Route::post('/login', [AuthController::class, 'login']);
});
// ================== HOME ==================
 
// web.php
Route::get('/sage/auth', [SageController::class, 'redirectToSage']);
Route::get('/sage/callback', [SageController::class, 'handleCallback']);



Route::middleware('auth')->group(function () {

// ================== DASHBOARD ==================

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // Your dashboard route
    Route::get('/locations', [DashboardController::class, 'locations'])->name('admin.locations'); // Your dashboard route
    Route::get('/locations/{id}', [DashboardController::class, 'locationsItem']); // Your dashboard route

    Route::get('/create-report', [ReportController::class, 'report'])->name('report.create'); // Your dashboard route
    Route::post('/save-report', [ReportController::class, 'saveReport'])->name('save-report');

    Route::get('/report-logs', [ReportController::class, 'reportLogs'])->name('report-logs'); // Your dashboard route
    Route::get('/summary/{id}', [ReportController::class, 'summary'])->name('summary'); // Your dashboard route

    Route::get('/summary-report', [ReportController::class, 'readDailySalesCsv']);

    Route::get('/summary-report2', [ReportController::class, 'exportGroupedSummary']);

    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');


     Route::get('/download/{id}', [ReportController::class, 'download'])->name('download'); // Your dashboard route
     Route::post('/download-file', [ReportController::class, 'downloadFile'])->name('download-file'); // Your dashboard route


     Route::get('/api/get-invoice-number', [ReportController::class, 'getInvoiceNumber']);


});
 
