<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\RestaurantController;

/*
|--------------------------------------------------------------------------
| NutriCycle API Routes
|--------------------------------------------------------------------------
*/

// ── Restoran ──────────────────────────────────────────────────────────────────
Route::prefix('restaurants')->group(function () {
    Route::get('/',        [RestaurantController::class, 'index']);
    Route::get('/stats',   [RestaurantController::class, 'stats']);
    Route::post('/',       [RestaurantController::class, 'store']);
    Route::get('/{restaurant}',    [RestaurantController::class, 'show']);
    Route::delete('/{restaurant}', [RestaurantController::class, 'destroy']);
});

Route::prefix('donations')->group(function () {
    Route::get('/',       [DonationController::class, 'index']);
    Route::get('/stats',  [DonationController::class, 'stats']);
    Route::post('/',      [DonationController::class, 'store']);
    Route::post('/import',[DonationController::class, 'import']);
    Route::get('/{donation}',    [DonationController::class, 'show']);
    Route::put('/{donation}',    [DonationController::class, 'update']);
    Route::delete('/{donation}', [DonationController::class, 'destroy']);
});

Route::prefix('recipients')->group(function () {
    Route::get('/',       [RecipientController::class, 'index']);
    Route::get('/stats',  [RecipientController::class, 'stats']);
    Route::post('/',      [RecipientController::class, 'store']);
    Route::post('/import',[RecipientController::class, 'import']);
    Route::get('/{recipient}',    [RecipientController::class, 'show']);
    Route::put('/{recipient}',    [RecipientController::class, 'update']);
    Route::delete('/{recipient}', [RecipientController::class, 'destroy']);
});

Route::prefix('distribution')->group(function () {
    Route::post('/run',           [DistributionController::class, 'run']);
    Route::get('/',               [DistributionController::class, 'index']);
    Route::get('/{session}',      [DistributionController::class, 'show']);
    Route::delete('/{session}',   [DistributionController::class, 'destroy']);
});