<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\ProfileController as AdminProfileController;

Route::get('/', function () {
    return view('backend.profile.login');
});

Route::get('/dashboard', function () {
    return view('backend.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::delete('/admin/logout', [AdminProfileController::class, 'AdminLogout'])->name('admin.logout');
Route::get('/admin/login', [AdminProfileController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminProfileController::class, 'adminLogin'])->name('admin.login.store');
Route::get('/admin/signup', [AdminProfileController::class, 'showSignupForm'])->name('admin.signup');
Route::post('/admin/signup', [AdminProfileController::class, 'adminSignup'])->name('admin.signup.store');
