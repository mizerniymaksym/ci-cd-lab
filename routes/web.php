<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TrafficReportController;
use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'placesCount' => Place::count(),
        'verifiedCount' => Place::where('is_verified', true)->count(),
        'categoriesCount' => Category::count(),
        'tagsCount' => Tag::count(),
    ]);
})->name('home');

Route::resource('places', PlaceController::class);
Route::resource('categories', CategoryController::class);
Route::resource('tags', TagController::class)->except('show');

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]))->name('health');

Route::get('/about', fn () => response()->json([
    'system' => 'RouteWise — GPS-навігатор',
    'version' => '0.7.0',
]))->name('about');

Route::get('/traffic-reports', [TrafficReportController::class, 'index'])
    ->name('traffic-reports.index');
