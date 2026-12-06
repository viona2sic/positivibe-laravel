<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Auth\PelangganLoginController;
use App\Http\Controllers\Auth\PelangganRegisterController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Pelanggan\ReservationController as PelangganReservationController;
use App\Http\Controllers\Pelanggan\RiwayatController as PelangganRiwayatController;
use App\Http\Controllers\Pelanggan\ProfilController as PelangganProfilController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\StudioController as AdminStudioController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;

/*
|--------------------------------------------------------------------------
| Route Publik (Guest)
|--------------------------------------------------------------------------
| Dapat diakses siapa saja tanpa autentikasi.
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/guest/dashboard', [HomeController::class, 'index']);


/*
|--------------------------------------------------------------------------
| Auth Pelanggan (Guest-only: belum login pelanggan)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest.pelanggan:pelanggan,admin'])->prefix('auth')->name('pelanggan.')->group(function () {
    Route::get('/login', [PelangganLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PelangganLoginController::class, 'login'])->name('login.submit');
    Route::get('/register', [PelangganRegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [PelangganRegisterController::class, 'register'])->name('register.submit');
});

// Logout pelanggan (butuh autentikasi pelanggan)
Route::post('/auth/logout', [PelangganLoginController::class, 'logout'])
    ->middleware('auth.pelanggan')
    ->name('pelanggan.logout');


/*
|--------------------------------------------------------------------------
| Route Pelanggan (Terautentikasi: guard pelanggan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    // Dashboard Pelanggan
    Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');

    // Route grup reservasi, riwayat, profil
    Route::get('/reservasi', [PelangganReservationController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/buat', [PelangganReservationController::class, 'create'])->name('reservasi.create');
    Route::get('/reservasi/slots', [PelangganReservationController::class, 'slots'])->name('reservasi.slots');
    Route::post('/reservasi', [PelangganReservationController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/{reservation}', [PelangganReservationController::class, 'show'])->name('reservasi.show');
    Route::post('/reservasi/{reservation}/payment', [PelangganReservationController::class, 'uploadPayment'])->name('reservasi.payment.upload');

    Route::get('/riwayat', [PelangganRiwayatController::class, 'index'])->name('riwayat.index');

    Route::get('/profil', [PelangganProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil', [PelangganProfilController::class, 'updateProfile'])->name('profil.update');
    Route::put('/profil/password', [PelangganProfilController::class, 'updatePassword'])->name('profil.password');
});


/*
|--------------------------------------------------------------------------
| Auth Admin (Guest-only: belum login admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest.admin:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
});

// Logout admin (butuh autentikasi admin)
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
    ->middleware('auth.admin')
    ->name('admin.logout');


/*
|--------------------------------------------------------------------------
| Route Admin (Terautentikasi: guard admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/reservations/{reservation}/check-in', [AdminDashboardController::class, 'checkIn'])->name('reservations.check-in');
    Route::post('/payments/{payment}/verify', [AdminDashboardController::class, 'verifyPayment'])->name('payments.verify');

    // Daftar & Detail Pelanggan
    Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/{pelanggan}', [AdminPelangganController::class, 'show'])->name('pelanggan.show');

    // CRUD Studio (Card Guest)
    Route::resource('studios', AdminStudioController::class)->except(['show']);

    // Pengaturan Jadwal & Blokir Slot (studio_schedules)
    Route::get('/schedules', [AdminScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules/generate', [AdminScheduleController::class, 'generate'])->name('schedules.generate');
    Route::patch('/schedules/{schedule}/toggle-block', [AdminScheduleController::class, 'toggleBlock'])->name('schedules.toggle-block');
    Route::delete('/schedules/{schedule}', [AdminScheduleController::class, 'destroy'])->name('schedules.destroy');

    // CRUD Equipment (Alat Sewa)
    Route::resource('equipment', AdminEquipmentController::class)->except(['show']);

    // CRUD Pengumuman & Agenda
    Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
});
