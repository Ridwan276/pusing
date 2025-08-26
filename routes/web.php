<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;

// Halaman awal
Route::get('/', function () {
    return view('welcome'); // atau redirect ke login
});

// Route untuk instruktur dan admin (akses penuh)
Route::middleware(['auth', 'role:instructor,admin'])->group(function () {
    Route::resource('courses', CourseController::class)->except(['index', 'show']);
    Route::resource('materials', MaterialController::class)->except(['index', 'show']);
});

// Route umum setelah login (semua pengguna)
Route::middleware('auth')->group(function () {
    // View profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Hanya melihat daftar dan detail course/material
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');

    // Halaman nilai (grades)
    Route::get('/grades', function () {
        return view('grades.index'); // Pastikan view ini ada
    })->name('grades.index');
});

// Admin khusus
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return 'Admin Dashboard';
    })->name('admin.dashboard');

    // Rute admin tambahan bisa ditaruh di sini
});

// Auth scaffolding Laravel (jangan dihapus)
require __DIR__.'/auth.php';
