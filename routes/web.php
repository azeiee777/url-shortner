<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\CelebrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Auth ──
Route::get('/login',    [LoginController::class,  'show'])->name('login');
Route::post('/login',   [LoginController::class,  'store']);
Route::post('/logout',  [LoginController::class,  'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register',[RegisterController::class, 'store']);

Route::get('/forgot-password',  [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
Route::get('/reset-password/{token}',  [ResetPasswordController::class, 'show'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.update');

// ── Dashboard (auth required) ──
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::delete('/dashboard/link/{id}', [DashboardController::class, 'deleteLink'])->name('dashboard.link.delete');
    Route::delete('/dashboard/qr/{id}', [DashboardController::class, 'deleteQr'])->name('dashboard.qr.delete');
    
    // User Analytics
    Route::get('/dashboard/analytics', [DashboardController::class, 'globalAnalytics'])->name('dashboard.analytics');
    Route::get('/dashboard/links/{id}/analytics', [DashboardController::class, 'linkAnalytics'])->name('dashboard.link.analytics');
});

// ── Public ──
Route::get('/', [LinkController::class, 'index'])->name('home');
Route::post('/shorten', [LinkController::class, 'shorten'])->middleware('throttle:shorten')->name('shorten');

// Put these named routes BEFORE the catch-all route
Route::view('about', 'about')->name('about');
Route::view('privacy-policy', 'privacy')->name('privacy');
Route::view('contact', 'contact')->name('contact');

// Celebration Pages — must be before the catch-all
Route::prefix('celebration')->name('celebration.')->group(function () {
    Route::get('/',        [CelebrationController::class, 'index'])->name('index');
    Route::post('/',       [CelebrationController::class, 'store'])->middleware('throttle:celebration')->name('store');
    Route::get('/{slug}',  [CelebrationController::class, 'show'])->name('show');
});

// QR Code Generator — must be before the catch-all
Route::prefix('tools')->name('tools.')->group(function () {
    Route::get('/qr-code', [QrCodeController::class, 'index'])->name('qr-code');
    Route::post('/qr-code/generate', [QrCodeController::class, 'generate'])->middleware('throttle:qr-code')->name('qr-code.generate');
});

// ── Admin Panel (auth + admin required) ──
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/',             [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',        [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/toggle-ban', [AdminController::class, 'toggleBan'])->name('user.toggle-ban');
    Route::get('/user/{id}/links', [AdminController::class, 'userLinks'])->name('user.links');
    Route::get('/links',        [AdminController::class, 'links'])->name('links');
    
    // Admin Analytics
    Route::get('/analytics', [AdminController::class, 'systemAnalytics'])->name('analytics.system');
    Route::get('/user/{id}/analytics', [AdminController::class, 'userAnalytics'])->name('analytics.user');
    Route::delete('/links/{id}', [AdminController::class, 'deleteLink'])->name('link.delete');
    Route::get('/unsafe-urls',  [AdminController::class, 'unsafeUrls'])->name('unsafe-urls');
    Route::get('/stats/json',   [AdminController::class, 'statsJson'])->name('stats.json');
});

// This catch-all route should be LAST
Route::get('{shortened_url}', [LinkController::class, 'redirect']);
