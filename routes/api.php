<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CategoryPlaceController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::apiResource('categories.places', CategoryPlaceController::class)
        ->only(['index', 'store', 'show'])
        ->scoped();
});