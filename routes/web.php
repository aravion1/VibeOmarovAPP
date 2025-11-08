<?php

use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Публичные маршруты
Route::get('/', [PropertyController::class, 'index'])->name('home');
Route::get('/privacy', function() {
    return view('privacy');
})->name('privacy');
Route::get('/properties/{city}', [PropertyController::class, 'showByCity'])->name('properties.city');
Route::get('/property/{id}', [PropertyController::class, 'show'])->name('property.show');

// Формы
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::post('/consultations', [ConsultationController::class, 'store'])->name('consultations.store');

// Маршруты аутентификации Breeze
require __DIR__.'/auth.php';

// Защищенные маршруты админки
Route::middleware(['auth'])->prefix('admin')->group(function() {
    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Properties
    Route::get('/properties', [PropertyController::class, 'adminIndex'])->name('admin.properties');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('admin.properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('admin.properties.store');
    Route::get('/properties/{id}/edit', [PropertyController::class, 'edit'])->name('admin.properties.edit');
    Route::put('/properties/{id}', [PropertyController::class, 'update'])->name('admin.properties.update');
    Route::delete('/properties/{id}', [PropertyController::class, 'destroy'])->name('admin.properties.destroy');
    Route::post('/properties/{id}/remove-image', [PropertyController::class, 'removeImage'])->name('admin.properties.remove-image');

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'adminIndex'])->name('admin.reviews');
    Route::post('/reviews/{id}/approve', [ReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    // Consultations
    Route::get('/consultations', [ConsultationController::class, 'adminIndex'])->name('admin.consultations');
    Route::post('/consultations/{id}/process', [ConsultationController::class, 'markAsProcessed'])->name('admin.consultations.process');
    Route::delete('/consultations/{id}', [ConsultationController::class, 'destroy'])->name('admin.consultations.destroy');
});

Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');