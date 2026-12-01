<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TrafficReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]))->name('health');

Route::get('/about', fn () => response()->json([
    'system' => 'RouteWise — GPS-навігатор',
    'version' => '0.6.0',
]))->name('about');

Route::prefix('places')->name('places.')->controller(PlaceController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{place}', 'show')->whereNumber('place')->name('show');

    Route::middleware('place.admin')->group(function () {
        Route::post('/', 'store')->name('store');
        Route::put('/{place}', 'update')->whereNumber('place')->name('update');
        Route::delete('/{place}', 'destroy')->whereNumber('place')->name('destroy');
    });
});

Route::prefix('categories')->name('categories.')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{category}', 'show')->whereNumber('category')->name('show');
    Route::post('/', 'store')->middleware('place.admin')->name('store');
});

Route::prefix('tags')->name('tags.')->controller(TagController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->middleware('place.admin')->name('store');
});

Route::get('/traffic-reports', [TrafficReportController::class, 'index'])
    ->name('traffic-reports.index');
