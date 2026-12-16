<?php

use App\Http\Controllers\Api\v1\CompanyController;
use App\Http\Controllers\Api\v1\JobApplicationController;
use App\Http\Controllers\Api\v1\JobApplicationStageController;
use App\Http\Controllers\Api\v1\TokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// The JSON API, version 1. Laravel puts "/api" in front of every URL in this file and gives every route
// the "api" middleware group, so the URLs stay /api/v1/... and the names api.v1.*, as in Week 4.
Route::prefix('v1')->name('api.v1.')->middleware('throttle:api')->group(function () {
    // Swap an email and password for a token. No login needed, of course.
    Route::post('/tokens', [TokenController::class, 'store'])->name('tokens.store');

    // Everything else needs a user, identified by a Bearer token.
    Route::middleware('auth:sanctum')->group(function () {
        Route::delete('/tokens/current', [TokenController::class, 'destroy'])->name('tokens.destroy');

        Route::apiResource('applications', JobApplicationController::class);
        Route::apiResource('companies', CompanyController::class);
        Route::post('/applications/{application}/stage', JobApplicationStageController::class)->name('applications.stage');
    });
});
