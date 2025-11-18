<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;






Route::middleware('guest')->group(function () {


// ================== AUTH ROUTES ==================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/submit-form', [AuthController::class, 'verifyUser'])->name('form.submit');

Route::post('/login', [AuthController::class, 'login']);
});
// ================== HOME ==================
 


Route::middleware('auth')->group(function () {

// ================== DASHBOARD ==================

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // Your dashboard route
    Route::get('/contacts', [ContactController::class, 'contacts'])->name('contacts'); // Your dashboard route
    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');


});
 
