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

Route::middleware(['auth:sanctum', 'account.verified'])->get('/user', function (Request $request) {
    abort_if($request->user()->is_banned, 403, 'This account is disabled.');

    return $request->user()->only(['id', 'name', 'email', 'created_at']) + ['plan' => $request->user()->plan()];
});

Route::prefix('v1')->middleware(['auth:sanctum', \App\Http\Middleware\RecordSecurityVisit::class, 'account.verified', 'throttle:api-links'])->group(function () {
    Route::get('/links', [LinkApiController::class, 'index']);
    Route::post('/links', [LinkApiController::class, 'store']);
    Route::get('/links/{id}', [LinkApiController::class, 'show']);
    Route::patch('/links/{id}', [LinkApiController::class, 'update']);
});
