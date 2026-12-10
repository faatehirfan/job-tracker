<?php

use App\Http\Controllers\Api\v1\JobApplicationController as ApiJobApplicationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('applications.index');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('applications', JobApplicationController::class); // semua method ade
    Route::resource('companies', CompanyController::class)->only(['index', 'create', 'store', 'show']); // only 4 methods.
});

// The JSON API, version 1. It uses the same session login as the pages above.
Route::prefix('api/v1')->name('api.v1.')->middleware('auth')->group(function () {
    Route::apiResource('applications', ApiJobApplicationController::class);
});
