<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TempatController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PendaftaranKajianController;
use App\Http\Controllers\KajianController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ValidasiKajianController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;


// Guest
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::resource('kajians', KajianController::class)->except(['destroy']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tempats', [TempatController::class, 'index'])->name('tempats.index');
    Route::get('/kajian', [KajianController::class, 'index'])->name('kajian.index');
    Route::resource('kajian', KajianController::class)->except(['destroy']);
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/pendaftaran-kajian/{pendaftaranKajian}', [PendaftaranKajianController::class, 'show'])
        ->name('pendaftaran-kajian.show');
});

Route::middleware(['auth', 'role:admin,panitia'])->group(function () {
    Route::get('/kajian/{kajian}/batal', [KajianController::class, 'batalForm'])->name('kajian.batal.form');
    Route::get('/kajian/create', [KajianController::class, 'create'])->name('kajian.create');
    Route::post('/kajian/create', [KajianController::class, 'store'])->name('kajian.store');
    Route::get('/kajian/{kajian}/edit', [KajianController::class, 'edit'])->name('kajian.edit');
    Route::post('/kajian/{kajian}/edit', [KajianController::class, 'update'])->name('kajian.update');
    Route::get('/kajian/{kajian}', [KajianController::class, 'show'])->name('kajian.show');
    Route::post('/kajian/{kajian}/batal', [KajianController::class, 'batal'])->name('kajian.batal');
    Route::get('/pendaftaran-kajian', [PendaftaranKajianController::class, 'adminIndex']) ->name('pendaftaran-kajian.admin.index');
    Route::resource('kajian', KajianController::class)->except(['destroy']); ->name('pendaftaran-kajian.admin.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/users', function () {
        return 'Halaman Kelola User - Berhasil masuk sebagai Admin!';
    })->name('users.index');

    Route::get('/validasi-kajian', [ValidasiKajianController::class, 'index'])->name('validasi.index');
    Route::post('/validasi-kajian/{kajian}', [ValidasiKajianController::class, 'store'])->name('validasi.store');

    Route::get('/role', [RoleController::class, 'index'])->name('role.index');
    Route::delete('/role/{role}', [RoleController::class, 'delete'])->name('role.delete');
    Route::get('/role/create', [RoleController::class, 'create'])->name('role.create');
    Route::post('/role/create', [RoleController::class, 'store'])->name('role.store');
    Route::get('/role/{role}/edit', [RoleController::class, 'edit'])->name('role.edit');
    Route::put('/role/{role}', [RoleController::class, 'update'])->name('role.update');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


    Route::resource('tempats', TempatController::class)
        ->except(['index', 'show']);


});

Route::middleware(['auth', 'role:jamaah'])->group(function () {
    Route::get('/kajians/{kajian}/pendaftaran', [PendaftaranKajianController::class, 'create'])
        ->name('pendaftaran-kajian.create');

    Route::post('/kajians/{kajian}/pendaftaran', [PendaftaranKajianController::class, 'store'])
        ->name('pendaftaran-kajian.store');

    Route::get('/katalog-kajian', [PendaftaranKajianController::class, 'index'])
        ->name('katalog-kajian.index');

    Route::get('/pendaftaran-saya', [PendaftaranKajianController::class, 'tiket'])
        ->name('pendaftaran-saya.index');
    });
});

Route::middleware(['auth', 'role:panitia'])->group(function () {
    Route::get('/peserta-kajian', [PendaftaranKajianController::class, 'adminIndex'])
        ->name('pendaftaran-kajian.panitia.index');

    Route::put('/peserta-kajian/peserta/{peserta}/kehadiran', [
        PendaftaranKajianController::class,
        'toggleAttendance',
    ])->name('peserta.kehadiran.toggle');
    Route::post('/peserta-kajian/peserta/{peserta}/checkin', [
        PendaftaranKajianController::class,
        'checkIn',
    ])->name('peserta.checkin.store');
});
