<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\TagController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
    });

    Route::get('/places', [PlaceController::class, 'index'])->name('places.index');
    Route::get('/places/{place}', [PlaceController::class, 'show'])->whereNumber('place')->name('places.show');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->whereNumber('category')->name('categories.show');
    Route::get('/tags', [TagController::class, 'index'])->name('tags.index');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/me', [AuthController::class, 'me'])->name('me');

        Route::post('/places', [PlaceController::class, 'store'])->name('places.store');
        Route::put('/places/{place}', [PlaceController::class, 'update'])->whereNumber('place')->name('places.update');
        Route::delete('/places/{place}', [PlaceController::class, 'destroy'])->whereNumber('place')->name('places.destroy');

        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->whereNumber('category')->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->whereNumber('category')->name('categories.destroy');

        Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
        Route::put('/tags/{tag}', [TagController::class, 'update'])->whereNumber('tag')->name('tags.update');
        Route::delete('/tags/{tag}', [TagController::class, 'destroy'])->whereNumber('tag')->name('tags.destroy');
    });
});
