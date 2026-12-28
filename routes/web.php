<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AgeGroupController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;

Route::get('/login', [LoginController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->name('login.store')->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('kelompok-usia', AgeGroupController::class)->parameters(['kelompok-usia' => 'ageGroup']);
    Route::resource('siswa', StudentController::class)->parameters(['siswa' => 'student']);
    Route::get('/tagihan', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::post('/tagihan/generate', [InvoiceController::class, 'generate'])->name('invoices.generate');
    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/pembayaran/{invoice}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/pembayaran/{invoice}', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
});
