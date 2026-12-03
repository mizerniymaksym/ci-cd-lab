<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TrafficReportController;
use App\Http\Controllers\WebAuthController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);
    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('places', PlaceController::class)->except(['index', 'show']);
    Route::resource('categories', CategoryController::class)->except(['index', 'show']);
    Route::resource('tags', TagController::class)->except(['index', 'show']);
});

Route::resource('places', PlaceController::class)->only(['index', 'show']);
Route::resource('categories', CategoryController::class)->only(['index', 'show']);
Route::resource('tags', TagController::class)->only(['index']);

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]))->name('health');

Route::get('/about', fn () => response()->json([
    'system' => 'RouteWise — GPS-навігатор',
    'version' => '0.8.0',
]))->name('about');

Route::get('/traffic-reports', [TrafficReportController::class, 'index'])
    ->name('traffic-reports.index');
