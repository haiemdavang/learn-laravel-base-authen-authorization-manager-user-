<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes - Protected by admin middleware
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/departments', [AdminController::class, 'departments'])->name('admin.departments');
    Route::get('/admin/units', [AdminController::class, 'units'])->name('admin.units');

    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('permissions', PermissionController::class)->except(['show'])->middleware('superadmin');
});

// Staff routes
Route::middleware(['auth'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/units', [StaffController::class, 'index'])->name('units.index');
    Route::get('/units/{unit}', [StaffController::class, 'show'])->name('units.show');
});

Route::get('/home', function () {
    return view('welcome');
})->name('home');
