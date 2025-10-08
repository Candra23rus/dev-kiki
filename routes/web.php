<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admindashboard', [AdminController::class, 'index'])->name('admindashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::put('/admin/update-status/{id}', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
    Route::post('/dashboard/update-status/{id}', [DashboardController::class, 'updateStatus'])->name('dashboard.updateStatus');
    Route::post('/dashboard/upload-sk/{id}', [DashboardController::class, 'uploadSK'])->name('dashboard.uploadSK');
    Route::get('/pengajuan', [DashboardController::class, 'pengajuan'])->name('pengajuan');
    Route::post('/submit-layanan', [DashboardController::class, 'ajuan_layanan'])->name('submit-layanan');
    Route::get('/next-step/{kode_pengajuan}', [DashboardController::class, 'nextStep'])->name('next-step');
    Route::post('/submit-data/{kode_pengajuan}', [DashboardController::class, 'submitData'])->name('submit-data');
    Route::get('/selesai/{kode_pengajuan}', [DashboardController::class, 'selesai'])->name('selesai');
    Route::get('/tracking', [App\Http\Controllers\DashboardController::class, 'tracking'])->name('tracking');
    Route::get('/tracking/cari', [App\Http\Controllers\DashboardController::class, 'caritracking'])->name('tracking.cari');
    Route::put('/admin/accept/{id}', [AdminController::class, 'accept'])->name('admin.accept');
    Route::put('/admin/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');



});