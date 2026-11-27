<?php

use App\Http\Controllers\Api\V1\JobApplicationController as ApiJobApplicationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('applications.index');
});

// Only for visitors who are not logged in.
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Only for logged-in users.
Route::middleware('auth')->group(function () {
    Route::post('/logout', LogoutController::class)->name('logout');

    Route::resource('applications', JobApplicationController::class); // semua method ade
    Route::resource('companies', CompanyController::class)->only(['index', 'create', 'store', 'show']); // only 4 methods.

});

// // The JSON API, version 1. It uses the same session login as the pages above.
// Route::prefix('api/v1')->name('api.v1.')->middleware('auth')->group(function () {
//     Route::apiResource('applications', ApiJobApplicationController::class);
// });
