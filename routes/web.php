<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CommunityPageController;
use App\Http\Controllers\Web\DuePageController;
use App\Http\Controllers\Web\EventPageController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Landing (Bisa diakses Guest & Auth)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/communities', [CommunityPageController::class, 'index'])->name('communities.index');


// Halaman Autentikasi (Khusus Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});



// Halaman & Aksi Terproteksi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Komunitas
    Route::get('/communities/create', [CommunityPageController::class, 'create'])->name('communities.create');
    Route::post('/communities', [CommunityPageController::class, 'store'])->name('communities.store');
    Route::post('/communities/{community}/join', [CommunityPageController::class, 'join'])->name('communities.join');

    // Acara
    Route::get('/events/create', [EventPageController::class, 'create'])->name('events.create');
    Route::post('/events', [EventPageController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventPageController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/join', [EventPageController::class, 'join'])->name('events.join');
    Route::post('/events/{event}/matches', [EventPageController::class, 'storeMatch'])->name('events.matches.store');
    Route::post('/events/{event}/calculate', [EventPageController::class, 'calculateDues'])->name('events.calculate');
    Route::post('/events/{event}/users/{user}/pay', [EventPageController::class, 'markUserPaid'])->name('events.users.pay');
    Route::post('/events/{event}/complete', [EventPageController::class, 'complete'])->name('events.complete');

    // Daftar Iuran (Read-Only untuk Peserta)
    Route::get('/dues', [DuePageController::class, 'index'])->name('dues.index');
    Route::post('/dues/{participant}/pay', [DuePageController::class, 'markPaid'])->name('dues.pay');

    // Rekap
    Route::get('/events/{event}/recap', [EventPageController::class, 'recap'])->name('events.recap');
});