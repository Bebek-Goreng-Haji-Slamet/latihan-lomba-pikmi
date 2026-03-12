<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodDonationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Landing Page (Public)
Route::get('/', [FoodDonationController::class, 'index'])->name('index');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Routes (Harus Login)
Route::middleware('auth')->group(function () {
    // Dashboard - List semua donasi
    Route::get('/dashboard', [FoodDonationController::class, 'dashboard'])->name('dashboard');

    // Create - Form tambah donasi baru
    Route::get('/create', [FoodDonationController::class, 'create'])->name('create');

    // Store - Simpan donasi baru
    Route::post('/store', [FoodDonationController::class, 'store'])->name('store');

    // Show - Detail donasi
    Route::get('/show/{id}', [FoodDonationController::class, 'show'])->name('show');

    // Edit - Form edit donasi
    Route::get('/edit/{id}', [FoodDonationController::class, 'edit'])->name('edit');

    // Update - Update donasi
    Route::put('/update/{id}', [FoodDonationController::class, 'update'])->name('update');

    // Delete - Hapus donasi
    Route::delete('/delete/{id}', [FoodDonationController::class, 'destroy'])->name('delete');

    // Admin Routes (Admin Only)
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::put('/admin/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
});
