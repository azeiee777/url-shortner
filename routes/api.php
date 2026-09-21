<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api-links'])->group(function () {
    Route::get('/links', [LinkApiController::class, 'index']);
    Route::post('/links', [LinkApiController::class, 'store']);
    Route::get('/links/{id}', [LinkApiController::class, 'show']);
    Route::patch('/links/{id}', [LinkApiController::class, 'update']);
});
