<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TempatController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Guest
Route::get('/', function () {
    return view('guest.home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tempats', [TempatController::class, 'index'])->name('tempats.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/users', function () {
        return 'Halaman Kelola User - Berhasil masuk sebagai Admin!';
    })->name('users.index');

    Route::get('/validasi-kajian', function () {
        return 'Halaman Validasi Kajian - Berhasil masuk sebagai Admin!';
    })->name('validasi.index');
    Route::get('/role', [RoleController::class, 'index'])->name('role.index');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    
});
