<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PracticeEvidenceController;
use App\Http\Controllers\PracticeReportController;
use App\Http\Controllers\ResolveController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/statistika', StatsController::class)->name('stats');

Route::inertia('/o-projektu', 'About')->name('about');
Route::inertia('/metodologija', 'Methodology')->name('methodology');
Route::inertia('/disclaimer', 'Disclaimer')->name('disclaimer');

Route::prefix('api')->group(function () {
    Route::post('/resolve', ResolveController::class)->name('api.resolve');
    Route::post('/lookups/{lookup}/feedback', FeedbackController::class)->name('api.feedback');
    Route::post('/practice-reports', PracticeReportController::class)
        ->middleware('throttle:5,10') // evidence uploads — keep spam manageable for moderation
        ->name('api.practice-reports');
});

// Evidence files live on the private disk; only the logged-in admin can view them.
Route::get('/admin/practice-evidence/{report}/{index}', PracticeEvidenceController::class)
    ->middleware('auth')
    ->whereNumber('index')
    ->name('admin.practice-evidence');
