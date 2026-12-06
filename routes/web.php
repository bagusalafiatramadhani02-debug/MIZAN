<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/users', function () {
        return 'Halaman Kelola User (M1) - Berhasil masuk sebagai Admin!';
    })->name('users.index');

    Route::get('/validasi-kajian', function () {
        return 'Halaman Validasi Kajian (T2) - Berhasil masuk sebagai Admin!';
    })->name('validasi.index');
});