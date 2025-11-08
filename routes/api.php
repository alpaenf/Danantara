<?php

use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\NewsController;
use App\Http\Controllers\API\PartnerController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API Routes
Route::prefix('v1')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Projects
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/featured', [ProjectController::class, 'featured']);
    Route::get('/projects/map', [ProjectController::class, 'map']);
    Route::get('/projects/{slug}', [ProjectController::class, 'show']);
    
    // News
    Route::get('/news', [NewsController::class, 'index']);
    Route::get('/news/featured', [NewsController::class, 'featured']);
    Route::get('/news/{slug}', [NewsController::class, 'show']);
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/reports/years', [ReportController::class, 'years']);
    Route::get('/reports/{slug}', [ReportController::class, 'show']);
    Route::get('/reports/{slug}/download', [ReportController::class, 'download']);
    
    // Partners
    Route::get('/partners', [PartnerController::class, 'index']);
    Route::get('/partners/type/{type}', [PartnerController::class, 'byType']);
});
