<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Dashboard Route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// User Profile Management Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authentication Routes (Login/Register)
require __DIR__.'/auth.php';

// Post & Feed Routes (Secured behind login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // The main feed page (Now protected!)
    Route::get('/', [PostController::class, 'index'])->name('home');
    
    // Post management routes
    Route::resource('posts', PostController::class)->except(['index', 'show']);
    
    // Custom route for the admin 'hide' feature
    Route::patch('/posts/{post}/hide', [PostController::class, 'toggleHide'])->name('posts.hide');
    
});