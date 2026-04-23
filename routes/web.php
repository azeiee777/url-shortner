<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\CelebrationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [LinkController::class, 'index'])->name('home');
Route::post('/shorten', [LinkController::class, 'shorten']);

// Put these named routes BEFORE the catch-all route
Route::view('about', 'about')->name('about');
Route::view('privacy-policy', 'privacy')->name('privacy');
Route::view('contact', 'contact')->name('contact');

// Celebration Pages — must be before the catch-all
Route::prefix('celebration')->name('celebration.')->group(function () {
    Route::get('/',        [CelebrationController::class, 'index'])->name('index');
    Route::post('/',       [CelebrationController::class, 'store'])->name('store');
    Route::get('/{slug}',  [CelebrationController::class, 'show'])->name('show');
});

// QR Code Generator — must be before the catch-all
Route::prefix('tools')->name('tools.')->group(function () {
    Route::get('/qr-code', [QrCodeController::class, 'index'])->name('qr-code');
    Route::post('/qr-code/generate', [QrCodeController::class, 'generate'])->name('qr-code.generate');
});

// This catch-all route should be LAST
Route::get('{shortened_url}', [LinkController::class, 'redirect']);
