<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdsController;

Route::prefix('/api/v1/')->middleware('guest')->group(function () {

    Route::get('ads', [AdsController::class, 'index'])->name('index');
    Route::get('ads/{id}', [AdsController::class, 'show'])->where(['id' => '[0-9]+'])->name('show');

    Route::post('ads', [AdsController::class, 'store'])
        ->name('store');
        
    Route::post('ads/event', [AdsController::class, 'store_event'])
        ->name('store_event');

});