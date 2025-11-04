<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

// Default homepage - shows first user's resume or redirects to login
Route::get('/', function () {
    // If there are any resumes, show the first one, otherwise go to login
    $firstResume = \App\Models\Resume::first();
    if ($firstResume) {
        return redirect()->route('resume.public', ['id' => $firstResume->user_id]);
    }
    return redirect()->route('login');
})->name('home');


// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes - requires authentication
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ResumeController::class, 'dashboard'])->name('dashboard');
    Route::get('/resume/edit', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::post('/resume/update', [ResumeController::class, 'update'])->name('resume.update');
});
// Public resume routes - NO LOGIN REQUIRED
Route::get('/resume/{id}', [ResumeController::class, 'publicView'])->name('resume.public');
