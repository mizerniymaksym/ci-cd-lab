<?php

use App\Http\Controllers\Api\V1\CategoryPlaceController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::apiResource('categories.places', CategoryPlaceController::class)
        ->only(['index', 'store', 'show'])
        ->scoped();
});
