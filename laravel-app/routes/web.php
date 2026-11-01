<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PredictionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - RAM Price Intelligence Portfolio
|--------------------------------------------------------------------------
|
| Public portfolio routes for visitors, evaluators, and students.
| STRICT: No login, no register, no admin dashboard, no user management.
| All pages are directly accessible.
|
*/

// Portfolio Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/prediction', [PageController::class, 'prediction'])->name('prediction');
Route::get('/analysis', [PageController::class, 'analysis'])->name('analysis');
Route::get('/dataset', [PageController::class, 'dataset'])->name('dataset');
Route::get('/model', [PageController::class, 'model'])->name('model');
Route::get('/documentation', [PageController::class, 'documentation'])->name('documentation');

// Machine Learning Prediction API Endpoints (Proxied through Laravel)
Route::post('/prediction/predict', [PredictionController::class, 'predict'])
    ->name('prediction.predict')
    ->middleware('throttle:60,1');

Route::get('/prediction/health', [PredictionController::class, 'health'])
    ->name('prediction.health')
    ->middleware('throttle:60,1');
