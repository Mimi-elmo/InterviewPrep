<?php

use App\Http\Controllers\ConceptController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\GeneratedQuestionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Domains (Feature 02)
    Route::resource('domains', DomainController::class);

    // Concepts (Feature 03)
    Route::patch('concepts/{concept}/status', [ConceptController::class, 'updateStatus'])
         ->name('concepts.updateStatus');
    Route::get('concepts/archived', [ConceptController::class, 'archived'])
         ->name('concepts.archived');
    Route::patch('concepts/{concept}/restore', [ConceptController::class, 'restore'])
         ->name('concepts.restore');
    Route::resource('domains.concepts', ConceptController::class);

    // AI Generation (Feature 04)
    Route::post('concepts/{concept}/generate', [GeneratedQuestionController::class, 'store'])
         ->name('questions.generate');
    Route::delete('generated-questions/{generatedQuestion}', [GeneratedQuestionController::class, 'destroy'])
         ->name('questions.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
