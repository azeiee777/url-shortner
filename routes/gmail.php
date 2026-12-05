<?php

use App\Http\Controllers\Admin\GoogleMailController;
use Illuminate\Support\Facades\Route;

// Setup remains reachable before email verification is activated; the controller
// additionally restricts all actions to the configured owner, never every admin.
Route::middleware(['auth', 'admin'])->prefix('admin/mail/google')->name('admin.mail.google')->group(function () {
    Route::get('/', [GoogleMailController::class, 'index']);
    Route::post('/connect', [GoogleMailController::class, 'start'])->middleware('throttle:3,1,gmail-connect:')->name('.connect');
    Route::get('/callback', [GoogleMailController::class, 'callback'])->middleware('throttle:10,1,gmail-callback:')->name('.callback');
    Route::post('/test', [GoogleMailController::class, 'test'])->middleware('throttle:1,1,gmail-test:')->name('.test');
});
