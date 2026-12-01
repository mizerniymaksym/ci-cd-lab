<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\TagController;
use Illuminate\Support\Facades\Route;

Route::prefix('places')->name('api.places.')->controller(PlaceController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{place}', 'show')->whereNumber('place')->name('show');

    Route::middleware('place.admin')->group(function () {
        Route::post('/', 'store')->name('store');
        Route::put('/{place}', 'update')->whereNumber('place')->name('update');
        Route::delete('/{place}', 'destroy')->whereNumber('place')->name('destroy');
    });
});

Route::prefix('categories')->name('api.categories.')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{category}', 'show')->whereNumber('category')->name('show');
    Route::post('/', 'store')->middleware('place.admin')->name('store');
});

Route::prefix('tags')->name('api.tags.')->controller(TagController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->middleware('place.admin')->name('store');
});
