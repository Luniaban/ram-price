<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PredictionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - RAM Price Intelligence Portfolio & Admin Dashboard
|--------------------------------------------------------------------------
*/

// Portfolio Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/prediction', [PageController::class, 'prediction'])->name('prediction');
Route::get('/analysis', [PageController::class, 'analysis'])->name('analysis');
Route::get('/dataset', [PageController::class, 'dataset'])->name('dataset');
Route::get('/model', [PageController::class, 'model'])->name('model');
Route::get('/documentation', [PageController::class, 'documentation'])->name('documentation');

// Public Feedback Submission
Route::post('/feedback', [FeedbackController::class, 'store'])
    ->name('feedback.store')
    ->middleware('throttle:20,1');

// Machine Learning Prediction API Endpoints (Proxied through Laravel)
Route::post('/prediction/predict', [PredictionController::class, 'predict'])
    ->name('prediction.predict')
    ->middleware('throttle:60,1');

Route::get('/prediction/health', [PredictionController::class, 'health'])
    ->name('prediction.health')
    ->middleware('throttle:60,1');

// Separate Admin Authentication & Moderation Dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.submit')
        ->middleware('throttle:10,1');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/feedbacks', [AdminFeedbackController::class, 'index'])->name('feedbacks.index');
        Route::get('/feedbacks/{feedback}', [AdminFeedbackController::class, 'show'])->name('feedbacks.show');
        Route::patch('/feedbacks/{feedback}/approve', [AdminFeedbackController::class, 'approve'])->name('feedbacks.approve');
        Route::patch('/feedbacks/{feedback}/reject', [AdminFeedbackController::class, 'reject'])->name('feedbacks.reject');
        Route::delete('/feedbacks/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedbacks.destroy');

        Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
        Route::patch('/testimonials/{feedback}/hide', [AdminTestimonialController::class, 'hide'])->name('testimonials.hide');
        Route::delete('/testimonials/{feedback}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');

        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
        Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    });
});
