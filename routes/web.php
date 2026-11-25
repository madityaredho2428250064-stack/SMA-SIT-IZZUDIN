<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// =========================================================
// 1. PUBLIC DISPLAY / LAYAR INFORMASI YAYASAN IZZUDIN
// =========================================================
Route::get('/', [DisplayController::class, 'index'])->name('display.index');
Route::get('/display/siswa/{student}', [DisplayController::class, 'studentDetail'])->name('display.student');
Route::get('/api/search-students', [DisplayController::class, 'search'])->name('display.search');

// =========================================================
// 2. AUTENTIKASI
// =========================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================================================
// 3. AREA GURU / ASATIDZ (PENCATATAN POIN & UPLOAD EXCEL)
// =========================================================
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');

    // Manajemen Catatan Poin
    Route::get('/points', [GuruController::class, 'pointsIndex'])->name('points.index');
    Route::get('/points/create', [GuruController::class, 'createPoint'])->name('points.create');
    Route::post('/points', [GuruController::class, 'storePoint'])->name('points.store');
    Route::get('/points/{point}/edit', [GuruController::class, 'editPoint'])->name('points.edit');
    Route::put('/points/{point}', [GuruController::class, 'updatePoint'])->name('points.update');
    Route::delete('/points/{point}', [GuruController::class, 'destroyPoint'])->name('points.destroy');

    // Upload File Excel Poin Prestasi & Pelanggaran
    Route::get('/upload-excel', [GuruController::class, 'showUpload'])->name('upload.index');
    Route::post('/upload-excel', [GuruController::class, 'processUpload'])->name('upload.process');
    Route::get('/download-template', [GuruController::class, 'downloadTemplate'])->name('template.download');
});

// =========================================================
// 4. AREA ADMIN (MANAJEMEN MASTER DATA & USER)
// =========================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Manajemen Siswa
    Route::get('/students', [AdminController::class, 'studentsIndex'])->name('students.index');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::put('/students/{student}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [AdminController::class, 'destroyStudent'])->name('students.destroy');

    // Manajemen Guru
    Route::get('/teachers', [AdminController::class, 'teachersIndex'])->name('teachers.index');
    Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('teachers.store');
    Route::put('/teachers/{teacher}', [AdminController::class, 'updateTeacher'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [AdminController::class, 'destroyTeacher'])->name('teachers.destroy');

    // Master Kategori
    Route::get('/categories', [AdminController::class, 'categoriesIndex'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Export Laporan Excel
    Route::get('/export', [AdminController::class, 'exportReport'])->name('export');
});

// =========================================================
// 5. AREA SISWA (PORTAL PRIBADI SISWA)
// =========================================================
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
});
