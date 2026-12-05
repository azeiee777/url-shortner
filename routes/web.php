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
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ProLinkController;
use App\Http\Controllers\ApiTokenController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Auth ──
Route::get('/login',    [LoginController::class,  'show'])->name('login');
Route::post('/login',   [LoginController::class,  'store'])->middleware('throttle:login');
Route::post('/logout',  [LoginController::class,  'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register',[RegisterController::class, 'store'])->middleware('throttle:5,1');

Route::get('/forgot-password',  [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}',  [ResetPasswordController::class, 'show'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/session/status', [\App\Http\Controllers\SessionController::class, 'status'])->middleware('throttle:120,1')->name('session.status');
    Route::post('/session/activity', [\App\Http\Controllers\SessionController::class, 'status'])->middleware('throttle:30,1')->name('session.activity');
    Route::post('/session/expire', [\App\Http\Controllers\SessionController::class, 'expire'])->middleware('throttle:30,1')->name('session.expire');
    Route::get('/email/verify', [\App\Http\Controllers\Auth\EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify-code', [\App\Http\Controllers\Auth\EmailVerificationController::class, 'confirmCode'])->middleware('throttle:6,1,verification-code:')->name('verification.code');
    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\Auth\EmailVerificationController::class, 'verify'])->middleware([\App\Http\Middleware\ValidateEmailVerificationLink::class, 'throttle:6,1,verification-link:'])->name('verification.verify');
    Route::post('/email/verification-notification', [\App\Http\Controllers\Auth\EmailVerificationController::class, 'resend'])->middleware('throttle:3,1,verification-resend:')->name('verification.send');
    Route::put('/email', [\App\Http\Controllers\Auth\EmailVerificationController::class, 'changeEmail'])->middleware('throttle:3,1,verification-email:')->name('verification.email');
});

// ── Dashboard (auth required) ──
Route::middleware(['auth', 'account.verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/onboarding/complete', [\App\Http\Controllers\OnboardingController::class, 'complete'])->middleware('throttle:10,1')->name('onboarding.complete');
    Route::delete('/dashboard/link/{id}', [DashboardController::class, 'deleteLink'])->name('dashboard.link.delete');
    Route::get('/dashboard/link/{id}/edit', [ProLinkController::class, 'edit'])->name('dashboard.link.edit');
    Route::put('/dashboard/link/{id}', [ProLinkController::class, 'update'])->middleware('throttle:30,1')->name('dashboard.link.update');
    Route::get('/dashboard/bulk', [ProLinkController::class, 'bulk'])->middleware('feature:bulk_links')->name('dashboard.bulk');
    Route::post('/dashboard/bulk', [ProLinkController::class, 'storeBulk'])->middleware(['feature:bulk_links', 'throttle:2,1'])->name('dashboard.bulk.store');
    Route::get('/dashboard/api', [ApiTokenController::class, 'index'])->name('dashboard.api');
    Route::post('/dashboard/api', [ApiTokenController::class, 'store'])->middleware(['feature:api_access', 'throttle:5,1'])->name('dashboard.api.store');
    Route::delete('/dashboard/api/{id}', [ApiTokenController::class, 'destroy'])->name('dashboard.api.destroy');
    Route::delete('/dashboard/qr/{id}', [DashboardController::class, 'deleteQr'])->name('dashboard.qr.delete');
    
    // User Analytics
    Route::get('/dashboard/analytics', [DashboardController::class, 'globalAnalytics'])->name('dashboard.analytics');
    Route::get('/dashboard/links/{id}/analytics', [DashboardController::class, 'linkAnalytics'])->name('dashboard.link.analytics');
    Route::get('/dashboard/analytics/export', [DashboardController::class, 'exportAnalytics'])->middleware(['feature:csv_export', 'throttle:10,1'])->name('dashboard.analytics.export');

    Route::post('/billing/checkout', [BillingController::class, 'checkout'])->middleware('throttle:5,1')->name('billing.checkout');
    Route::get('/billing/success', [BillingController::class, 'success'])->name('billing.success');
    Route::get('/billing/manage', [BillingController::class, 'manage'])->name('billing.manage');
    Route::post('/billing/portal', [BillingController::class, 'portal'])->middleware('throttle:10,1')->name('billing.portal');
    Route::post('/billing/refresh', [BillingController::class, 'refresh'])->middleware('throttle:2,1')->name('billing.refresh');
});

Route::get('/pricing', [BillingController::class, 'pricing'])->name('pricing');
Route::post('/billing/webhook/dodo', [BillingController::class, 'webhook'])->name('billing.webhook.dodo');
Route::post('/{shortened_url}/unlock', [LinkController::class, 'unlock'])->middleware('throttle:unlock')->name('link.unlock');
Route::get('/preview/{shortened_url}', [LinkController::class, 'preview'])->name('link.preview');
Route::post('/preview/{shortened_url}/continue', [LinkController::class, 'continueToDestination'])->middleware('throttle:30,1,link-continue:')->name('link.continue');
Route::view('/legal/terms', 'legal.terms')->name('terms');
Route::view('/legal/refunds', 'legal.refunds')->name('refunds');

// ── Public ──
Route::get('/', [LinkController::class, 'index'])->name('home');
Route::post('/shorten', [LinkController::class, 'shorten'])->middleware(['auth', 'account.verified', 'throttle:shorten'])->name('shorten');

// Put these named routes BEFORE the catch-all route
Route::view('about', 'about')->name('about');
Route::view('privacy-policy', 'privacy')->name('privacy');
Route::view('contact', 'contact')->name('contact');

// Celebration Pages — must be before the catch-all
Route::prefix('celebration')->name('celebration.')->group(function () {
    Route::get('/',        [CelebrationController::class, 'index'])->middleware('account.verified')->name('index');
    Route::post('/',       [CelebrationController::class, 'store'])->middleware(['auth', 'account.verified', 'throttle:celebration'])->name('store');
    Route::get('/{slug}',  [CelebrationController::class, 'show'])->name('show');
});

// QR Code Generator — must be before the catch-all
Route::prefix('tools')->middleware('account.verified')->name('tools.')->group(function () {
    Route::view('/whatsapp-qr-code', 'tools.whatsapp-qr')->name('whatsapp-qr');
    Route::view('/campaign-links', 'tools.campaign-links')->name('campaign-links');
    Route::get('/qr-code', [QrCodeController::class, 'index'])->name('qr-code');
    Route::post('/qr-code/generate', [QrCodeController::class, 'generate'])->middleware(['auth', 'account.verified', 'throttle:qr-code'])->name('qr-code.generate');
});

// ── Admin Panel (auth + admin required) ──
Route::prefix('admin')->middleware(['auth', 'account.verified', 'admin'])->name('admin.')->group(function () {
    Route::get('/',             [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',        [AdminController::class, 'users'])->name('users');
    Route::get('/deleted-records', [\App\Http\Controllers\Admin\DeletedRecordsController::class, 'index'])->name('deleted-records');
    Route::post('/deleted-records/{type}/{id}/restore', [\App\Http\Controllers\Admin\DeletedRecordsController::class, 'restore'])->whereNumber('id')->middleware('throttle:20,1')->name('deleted-records.restore');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users',       [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}',   [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{id}/toggle-ban', [AdminController::class, 'toggleBan'])->name('user.toggle-ban');
    Route::post('/users/{id}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('user.toggle-admin');
    Route::get('/user/{id}/links', [AdminController::class, 'userLinks'])->name('user.links');
    Route::get('/links',        [AdminController::class, 'links'])->name('links');
    Route::get('/links/{id}/analytics', [\App\Http\Controllers\Admin\LinkAnalyticsController::class, 'show'])->whereNumber('id')->name('link.analytics');
    
    // Admin Analytics
    Route::get('/analytics', [AdminController::class, 'systemAnalytics'])->name('analytics.system');
    Route::get('/growth', [\App\Http\Controllers\Admin\GrowthController::class, 'index'])->name('growth');
    Route::get('/security-events', [\App\Http\Controllers\Admin\SecurityEventsController::class, 'index'])->name('security-events');
    Route::get('/user/{id}/analytics', [AdminController::class, 'userAnalytics'])->name('analytics.user');
    Route::delete('/links/{id}', [AdminController::class, 'deleteLink'])->name('link.delete');
    Route::get('/unsafe-urls',  [AdminController::class, 'unsafeUrls'])->name('unsafe-urls');
    Route::patch('/unsafe-urls/{unsafeUrl}/status', [AdminController::class, 'updateUnsafeUrlStatus'])->name('unsafe-urls.status');
    Route::get('/stats/json',   [AdminController::class, 'statsJson'])->name('stats.json');
});

// This catch-all route should be LAST
require __DIR__.'/gmail.php';
Route::get('{shortened_url}', [LinkController::class, 'redirect']);
