<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AgeGroupController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ParentPortal\ParentLoginController;
use App\Http\Controllers\ParentPortal\ParentDashboardController;
use App\Http\Controllers\ParentPortal\ParentInvoiceController;
use App\Http\Controllers\ParentPortal\ParentAttendanceController;
use App\Http\Controllers\ParentPortal\ParentPasswordController;
use App\Http\Middleware\EnsureParentAuthenticated;

Route::get('/', function () {
    $tournaments = \App\Models\Tournament::where('status','published')->where('event_at','>=',now()->subDay())->orderBy('event_at')->take(6)->get();
    return view('landing.index', compact('tournaments'));
})->name('home');

// Administrator authentication
Route::get('/admin/login', [LoginController::class, 'show'])->name('login')->middleware('guest');
Route::post('/admin/login', [LoginController::class, 'login'])->name('login.store')->middleware('guest');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
// Backward-compatible login URL
Route::redirect('/login', '/admin/login');

// Parent / guardian portal uses the student's automatically generated ID.
Route::get('/orang-tua/login', [ParentLoginController::class,'show'])->name('parent.login');
Route::post('/orang-tua/login', [ParentLoginController::class,'login'])->name('parent.login.store');
Route::post('/orang-tua/logout', [ParentLoginController::class,'logout'])->name('parent.logout');
Route::prefix('orang-tua')->name('parent.')->middleware(EnsureParentAuthenticated::class)->group(function(){
    Route::get('/dashboard', ParentDashboardController::class)->name('dashboard');
    Route::get('/absensi', [ParentAttendanceController::class,'index'])->name('attendance.index');
    Route::get('/tagihan-spp', [ParentInvoiceController::class,'index'])->name('invoices.index');
    Route::post('/tagihan-spp/{invoice}/bukti', [ParentInvoiceController::class,'upload'])->name('invoices.upload');
    Route::get('/password', [ParentPasswordController::class,'edit'])->name('password.edit');
    Route::put('/password', [ParentPasswordController::class,'update'])->name('password.update');
});

Route::prefix('admin')->middleware('auth')->group(function(){
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('kelompok-usia', AgeGroupController::class)->parameters(['kelompok-usia'=>'ageGroup']);
    Route::resource('siswa', StudentController::class)->parameters(['siswa'=>'student']);
    Route::get('/tagihan',[InvoiceController::class,'index'])->name('invoices.index');
    Route::post('/tagihan/generate',[InvoiceController::class,'generate'])->name('invoices.generate');
    Route::get('/pembayaran',[PaymentController::class,'index'])->name('payments.index');
    Route::get('/pembayaran/{invoice}',[PaymentController::class,'show'])->name('payments.show');
    Route::post('/pembayaran/{invoice}',[PaymentController::class,'store'])->name('payments.store');
    Route::post('/pembayaran/{invoice}/verifikasi-bukti',[PaymentController::class,'verifyProof'])->name('payments.verify-proof');
    Route::get('/laporan',[ReportController::class,'index'])->name('reports.index');
    Route::resource('turnamen',TournamentController::class)->parameters(['turnamen'=>'tournament'])->names('tournaments');
    Route::get('/absensi',[AttendanceController::class,'index'])->name('attendance.index');
    Route::post('/absensi',[AttendanceController::class,'store'])->name('attendance.store');
});

Route::redirect('/admin','/admin/dashboard');
