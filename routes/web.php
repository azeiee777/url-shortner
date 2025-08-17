<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkController;
use App\Models\Link;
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

// This catch-all route should be LAST
Route::get('{shortened_url}', [LinkController::class, 'redirect']);
