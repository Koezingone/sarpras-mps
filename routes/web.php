<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\SarprasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ChecklistDefinitionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN DEPAN
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
});

// 2. DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. PROFILE USER
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
//  APLIKASI UTAMA
// =========================================================================

Route::middleware(['auth', 'verified'])->group(function () {

    // --- A. ALUR CHECKLIST (OPERASIONAL - SEMUA ROLE) ---
    Route::get('/checklist/menu', [ChecklistController::class, 'index'])->name('checklist.menu');
    Route::get('/checklist/scan', [ChecklistController::class, 'scan'])->name('checklist.scan');
    Route::get('/checklist/frequency', [ChecklistController::class, 'frequency'])->name('checklist.frequency');
    Route::get('/checklist/form', [ChecklistController::class, 'form'])->name('checklist.form');
    Route::post('/checklist/store', [ChecklistController::class, 'store'])->name('checklist.store');


    // --- B. ALUR LAPORAN (READ ONLY - SEMUA ROLE) ---
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/pdf', [LaporanController::class, 'pdf'])->name('pdf');

        // Halaman Detail
        Route::get('/harian', [LaporanController::class, 'harian'])->name('harian');
        Route::get('/mingguan', [LaporanController::class, 'mingguan'])->name('mingguan');
        Route::get('/bulanan', [LaporanController::class, 'bulanan'])->name('bulanan');
        Route::get('/semester', [LaporanController::class, 'semester'])->name('semester');
        Route::get('/tahunan', [LaporanController::class, 'tahunan'])->name('tahunan');
        Route::get('/rusak', [LaporanController::class, 'rusak'])->name('rusak');
        Route::get('/bagus', [LaporanController::class, 'bagus'])->name('bagus');
    });


    // --- C. MASTER DATA ASET (CRUD - SEMUA ROLE) ---
    Route::get('/sarpras/{id}/print', [SarprasController::class, 'print'])->name('sarpras.print');
    Route::resource('sarpras', SarprasController::class);


    // --- D. MANAJEMEN LAPORAN (EDIT & HAPUS) ---

    // 1. Edit & Update (BISA SEMUA ROLE: Admin, Supervisor, Pegawai)
    // Dikeluarkan dari middleware role agar pegawai bisa memperbaiki laporannya sendiri
    Route::get('/checklist/{id}/edit', [ChecklistController::class, 'edit'])->name('checklist.edit');
    Route::put('/checklist/{id}', [ChecklistController::class, 'update'])->name('checklist.update');

    // 2. Hapus (HANYA ADMIN & SUPERVISOR)
    // Pegawai tidak bisa menghapus laporan
    Route::middleware(['role:Admin,Supervisor'])->group(function () {
        Route::delete('/checklist/{id}', [ChecklistController::class, 'destroy'])->name('checklist.destroy');
    });


    // --- E. MASTER CHECKLIST DEFINITION (ADMIN & SUPERVISOR SAJA) ---
    Route::middleware(['role:Admin,Supervisor'])->group(function () {
        Route::resource('master-checklist', ChecklistDefinitionController::class)
            ->only(['index', 'store', 'update', 'destroy']);
    });


    // --- F. KELOLA USER (HANYA ADMIN) ---
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('kelola-user', UserController::class);
    });
});

require __DIR__ . '/auth.php';
