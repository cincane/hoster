<?php

use App\Livewire\Auth\Login;
use Illuminate\Http\Request;
use App\Livewire\Auth\Register;
use App\Livewire\Admin\ListUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Livewire\User\Product as UserProduct;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// Halaman notice kalau email belum terverifikasi
Route::get('/email/verify', function () {
    return view('livewire.auth.verify-email'); // Buat view ini di resources/views/auth/verify-email.blade.php
})->middleware('auth')->name('verification.notice');

// Route proses verifikasi email dari link yang dikirim
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill(); // tandai email sudah diverifikasi
    return redirect('/'); // redirect ke dashboard atau halaman utama
})->middleware(['auth', 'signed'])->name('verification.verify');

// Route untuk mengirim ulang email verifikasi
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Public: login & register - menggunakan view manual dengan layout auth
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
// After login: routes protected by auth & verified
Route::middleware(['auth', 'verified'])->group(function () {
    // admin-only
    Route::middleware('isAdmin')->group(function () {
        Route::get('/admin', AdminDashboard::class)->name('admin.dashboard');
        Route::get('/admin/users', ListUser::class)->name('admin.users');
    });

    // product page for regular users (and admins can still access if you want)
    Route::get('/product', UserProduct::class)->name('product');

    // fallback: root redirect based on role
    Route::get('/', function () {
        $user = Auth::user();
        if ($user && ($user->username === 'admin' || $user->role === 'admin')) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('product');
    })->middleware(['auth', 'verified']);
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');


