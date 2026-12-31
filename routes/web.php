<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdsController;
use App\Http\Controllers\Admin\DeletedRecordsController;
use App\Http\Controllers\Admin\GreetingCardsController;
use App\Http\Controllers\Admin\GrowthController;
use App\Http\Controllers\Admin\LinkAnalyticsController;
use App\Http\Controllers\Admin\OffersController;
use App\Http\Controllers\Admin\SecurityAlertsController;
use App\Http\Controllers\Admin\SecurityEventsController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\CelebrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GreetingCardController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\LinkReportController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProLinkController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SessionController;
use App\Http\Middleware\ValidateEmailVerificationLink;
use Illuminate\Support\Facades\Route;

// ── Auth ──
Route::get('/login',    [LoginController::class,  'show'])->name('login');
Route::post('/login',   [LoginController::class,  'store'])->middleware('throttle:login');
Route::post('/logout',  [LoginController::class,  'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');

Route::get('/forgot-password',  [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}',  [ResetPasswordController::class, 'show'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/session/status', [SessionController::class, 'status'])->middleware('throttle:120,1')->name('session.status');
    Route::post('/session/activity', [SessionController::class, 'status'])->middleware('throttle:30,1')->name('session.activity');
    Route::post('/session/expire', [SessionController::class, 'expire'])->middleware('throttle:30,1')->name('session.expire');
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify-code', [EmailVerificationController::class, 'confirmCode'])->middleware('throttle:6,1,verification-code:')->name('verification.code');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware([ValidateEmailVerificationLink::class, 'throttle:6,1,verification-link:'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])->middleware('throttle:3,1,verification-resend:')->name('verification.send');
    Route::put('/email', [EmailVerificationController::class, 'changeEmail'])->middleware('throttle:3,1,verification-email:')->name('verification.email');
});

// ── Workspace (signed in and verified) ──
Route::middleware(['auth', 'account.verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/onboarding/complete', [OnboardingController::class, 'complete'])->middleware('throttle:10,1')->name('onboarding.complete');
    Route::delete('/dashboard/link/{id}', [DashboardController::class, 'deleteLink'])->name('dashboard.link.delete');
    Route::get('/dashboard/link/{id}/edit', [ProLinkController::class, 'edit'])->name('dashboard.link.edit');
    Route::put('/dashboard/link/{id}', [ProLinkController::class, 'update'])->middleware('throttle:30,1')->name('dashboard.link.update');
    Route::get('/dashboard/bulk', [ProLinkController::class, 'bulk'])->middleware('feature:bulk_links')->name('dashboard.bulk');
    Route::post('/dashboard/bulk', [ProLinkController::class, 'storeBulk'])->middleware(['feature:bulk_links', 'throttle:2,1'])->name('dashboard.bulk.store');
    Route::get('/dashboard/api', [ApiTokenController::class, 'index'])->name('dashboard.api');
    Route::post('/dashboard/api', [ApiTokenController::class, 'store'])->middleware(['feature:api_access', 'throttle:5,1'])->name('dashboard.api.store');
    Route::delete('/dashboard/api/{id}', [ApiTokenController::class, 'destroy'])->name('dashboard.api.destroy');
    Route::delete('/dashboard/qr/{id}', [DashboardController::class, 'deleteQr'])->name('dashboard.qr.delete');

    Route::get('/dashboard/analytics', [DashboardController::class, 'globalAnalytics'])->name('dashboard.analytics');
    Route::get('/dashboard/links/{id}/analytics', [DashboardController::class, 'linkAnalytics'])->name('dashboard.link.analytics');
    Route::get('/dashboard/analytics/export', [DashboardController::class, 'exportAnalytics'])->middleware(['feature:csv_export', 'throttle:10,1'])->name('dashboard.analytics.export');

    Route::get('/account', [AccountController::class, 'show'])->name('account');
    Route::put('/account', [AccountController::class, 'updateProfile'])->middleware('throttle:10,1')->name('account.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->middleware('throttle:5,1')->name('account.password');
    Route::delete('/account', [AccountController::class, 'destroy'])->middleware('throttle:5,1')->name('account.destroy');

    Route::post('/billing/checkout', [BillingController::class, 'checkout'])->middleware('throttle:5,1')->name('billing.checkout');
    Route::get('/billing/success', [BillingController::class, 'success'])->name('billing.success');
    Route::get('/billing/manage', [BillingController::class, 'manage'])->name('billing.manage');
    Route::post('/billing/portal', [BillingController::class, 'portal'])->middleware('throttle:10,1')->name('billing.portal');
    Route::post('/billing/refresh', [BillingController::class, 'refresh'])->middleware('throttle:2,1')->name('billing.refresh');
});

Route::get('/pricing', [BillingController::class, 'pricing'])->name('pricing');
Route::post('/billing/webhook/dodo', [BillingController::class, 'webhook'])->name('billing.webhook.dodo');
Route::post('/{shortened_url}/unlock', [LinkController::class, 'unlock'])->middleware('throttle:unlock')->name('link.unlock');
Route::get('/preview/{shortened_url}', [LinkController::class, 'preview'])->middleware('throttle:redirect')->name('link.preview');
Route::post('/preview/{shortened_url}/continue', [LinkController::class, 'continueToDestination'])->middleware('throttle:30,1,link-continue:')->name('link.continue');

// ── Public pages ──
Route::get('/', [LinkController::class, 'index'])->name('home');
Route::post('/start', [LinkController::class, 'start'])->middleware('throttle:20,1')->name('start');
Route::post('/shorten', [LinkController::class, 'shorten'])->middleware(['auth', 'account.verified', 'throttle:shorten'])->name('shorten');

Route::view('about', 'about')->name('about');
Route::view('privacy-policy', 'privacy')->name('privacy');
Route::view('contact', 'contact')->name('contact');
Route::view('/legal/terms', 'legal.terms')->name('terms');
Route::view('/legal/refunds', 'legal.refunds')->name('refunds');
Route::get('/report', [LinkReportController::class, 'create'])->name('report');
Route::post('/report', [LinkReportController::class, 'store'])->middleware('throttle:report')->name('report.store');
Route::get('/guides', [SeoController::class, 'guides'])->name('guides.index');
Route::get('/guides/{slug}', [SeoController::class, 'guide'])->name('guides.show');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->withoutMiddleware('web')->name('sitemap');

// Anyone can read these pages, so search engines can too. Creating something still needs a verified account.
Route::prefix('celebration')->name('celebration.')->group(function () {
    Route::get('/',        [CelebrationController::class, 'index'])->name('index');
    Route::post('/',       [CelebrationController::class, 'store'])->middleware(['auth', 'account.verified', 'throttle:celebration'])->name('store');
    Route::get('/{slug}',  [CelebrationController::class, 'show'])->middleware('throttle:redirect')->name('show');
    Route::delete('/{slug}', [CelebrationController::class, 'destroy'])->middleware(['auth', 'account.verified'])->name('destroy');
});

// Greeting cards. Writing one needs no account; whoever made a card is recognised by account or browser session.
Route::prefix('cards')->name('cards.')->controller(GreetingCardController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->middleware('throttle:cards')->name('store');
    Route::where(['slug' => '[A-Za-z0-9]{10}'])->group(function () {
        Route::get('/{slug}', 'show')->middleware('throttle:card-view')->name('show');
        Route::put('/{slug}', 'update')->middleware('throttle:cards')->name('update');
        Route::delete('/{slug}', 'destroy')->name('destroy');
        Route::get('/{slug}/share', 'share')->name('share');
        Route::get('/{slug}/edit', 'edit')->name('edit');
        Route::get('/{slug}/activity', 'activity')->middleware('throttle:card-view')->name('activity');
        Route::post('/{slug}/alerts', 'alerts')->middleware('throttle:cards')->name('alerts');
        Route::get('/{slug}/answers', 'answers')->middleware(['signed:relative', 'throttle:card-view'])->name('answers');
        Route::post('/{slug}/quiet', 'quiet')->middleware(['signed:relative', 'throttle:cards'])->name('quiet');
        Route::post('/{slug}/copy', 'copy')->middleware('throttle:cards')->name('copy');
        Route::get('/{slug}/cover.jpg', 'cover')->middleware('throttle:card-view')->name('cover');
        Route::get('/{slug}/{kind}', 'media')->whereIn('kind', ['photo', 'voice'])->middleware('throttle:card-view')->name('media');
        Route::post('/{slug}/opened', 'opened')->middleware('throttle:card-view')->name('opened');
        Route::post('/{slug}/reply', 'reply')->middleware('throttle:cards')->name('reply');
        Route::post('/{slug}/report', 'report')->middleware('throttle:report')->name('report');
    });
});

Route::prefix('tools')->name('tools.')->group(function () {
    Route::view('/', 'tools.index')->name('index');
    Route::view('/whatsapp-qr-code', 'tools.whatsapp-qr')->name('whatsapp-qr');
    Route::view('/campaign-links', 'tools.campaign-links')->name('campaign-links');
    Route::view('/utm-builder', 'tools.utm-builder')->name('utm-builder');
    Route::get('/qr-code', [QrCodeController::class, 'index'])->name('qr-code');
    Route::post('/qr-code/generate', [QrCodeController::class, 'generate'])->middleware(['auth', 'account.verified', 'throttle:qr-code'])->name('qr-code.generate');
});

// ── Admin Panel ──
Route::prefix('admin')->middleware(['auth', 'account.verified', 'admin'])->name('admin.')->group(function () {
    Route::get('/',             [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',        [AdminController::class, 'users'])->name('users');
    Route::get('/deleted-records', [DeletedRecordsController::class, 'index'])->name('deleted-records');
    Route::post('/deleted-records/{type}/{id}/restore', [DeletedRecordsController::class, 'restore'])->whereNumber('id')->middleware('throttle:20,1')->name('deleted-records.restore');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users',       [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}',   [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{id}/toggle-ban', [AdminController::class, 'toggleBan'])->name('user.toggle-ban');
    Route::post('/users/{id}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('user.toggle-admin');
    Route::get('/user/{id}/links', [AdminController::class, 'userLinks'])->name('user.links');
    Route::get('/links',        [AdminController::class, 'links'])->name('links');
    Route::get('/links/{id}/analytics', [LinkAnalyticsController::class, 'show'])->whereNumber('id')->name('link.analytics');
    Route::post('/links/{id}/unblock', [SecurityAlertsController::class, 'unblock'])->whereNumber('id')->name('link.unblock');

    Route::get('/analytics', [AdminController::class, 'systemAnalytics'])->name('analytics.system');
    Route::get('/growth', [GrowthController::class, 'index'])->name('growth');
    Route::put('/growth/tools', [GrowthController::class, 'tools'])->name('growth.tools');
    Route::get('/alerts', [SecurityAlertsController::class, 'index'])->name('alerts');
    Route::post('/alerts/{alert}/resolve', [SecurityAlertsController::class, 'resolve'])->name('alerts.resolve');
    Route::put('/alerts/notifications', [SecurityAlertsController::class, 'notifications'])->name('alerts.notifications');
    Route::get('/cards', [GreetingCardsController::class, 'index'])->name('cards');
    Route::post('/cards/{id}/block', [GreetingCardsController::class, 'block'])->whereNumber('id')->name('cards.block');
    Route::get('/ads', [AdsController::class, 'index'])->name('ads');
    Route::put('/ads', [AdsController::class, 'update'])->name('ads.update');
    Route::get('/offers', [OffersController::class, 'index'])->name('offers');
    Route::put('/offers', [OffersController::class, 'update'])->name('offers.update');
    Route::put('/offers/welcome', [OffersController::class, 'welcome'])->name('offers.welcome');
    Route::get('/offers/welcome/preview', [OffersController::class, 'previewWelcome'])->name('offers.welcome.preview');
    Route::post('/offers/welcome/test', [OffersController::class, 'testWelcome'])->middleware('throttle:3,1,welcome-test:')->name('offers.welcome.test');
    Route::get('/security-events', [SecurityEventsController::class, 'index'])->name('security-events');
    Route::get('/user/{id}/analytics', [AdminController::class, 'userAnalytics'])->name('analytics.user');
    Route::delete('/links/{id}', [AdminController::class, 'deleteLink'])->name('link.delete');
    Route::get('/unsafe-urls',  [AdminController::class, 'unsafeUrls'])->name('unsafe-urls');
    Route::patch('/unsafe-urls/{unsafeUrl}/status', [AdminController::class, 'updateUnsafeUrlStatus'])->name('unsafe-urls.status');
    Route::get('/stats/json',   [AdminController::class, 'statsJson'])->name('stats.json');
});

require __DIR__.'/gmail.php';

// This catch-all route must be LAST
Route::get('{shortened_url}', [LinkController::class, 'redirect'])->middleware('throttle:redirect')->name('link.open');
