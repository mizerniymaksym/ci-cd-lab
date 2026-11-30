<?php

use App\Http\Controllers\PlaceController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\TrafficReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/health', [SystemController::class, 'health'])->name('health');
Route::get('/about', [SystemController::class, 'about'])->name('about');

Route::prefix('places')->name('places.')->group(function () {
    Route::get('/', [PlaceController::class, 'index'])->name('index');

    Route::post('/', [PlaceController::class, 'store'])
        ->middleware('place.admin')
        ->name('store');

    Route::get('/{id}', [PlaceController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});

Route::get('/traffic-reports', [TrafficReportController::class, 'index'])
    ->name('traffic-reports.index');
