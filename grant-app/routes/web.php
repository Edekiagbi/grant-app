<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Main Routes
Route::get('/', function () {
    return view('welcome');
});

// Redirect based on user role
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('applicant.dashboard');
    }
})->middleware('auth')->name('dashboard');

// Public Pages
Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

// Guest Routes (no authentication required)
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
    
    // Password Reset Routes (use Laravel's built-in Auth routes)
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
    
    Route::get('/reset-password/{token}', function ($token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');
    
    // Email Verification Route
    Route::get('/email/verify', function () {
        return view('auth.verify');
    })->name('verification.notice')->middleware('auth');
});

// Logout Route (accessible to all authenticated users)
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Admin Routes (require admin role)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    
    // User Management
    Route::get('/users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('users.show');
    Route::put('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy');
    
    // Grant Management
    Route::get('/grants', [App\Http\Controllers\Admin\GrantManagementController::class, 'index'])->name('grants.index');
    Route::get('/grants/create', [App\Http\Controllers\Admin\GrantManagementController::class, 'create'])->name('grants.create');
    Route::post('/grants', [App\Http\Controllers\Admin\GrantManagementController::class, 'store'])->name('grants.store');
    Route::get('/grants/{grant}', [App\Http\Controllers\Admin\GrantManagementController::class, 'show'])->name('grants.show');
    Route::get('/grants/{grant}/edit', [App\Http\Controllers\Admin\GrantManagementController::class, 'edit'])->name('grants.edit');
    Route::put('/grants/{grant}', [App\Http\Controllers\Admin\GrantManagementController::class, 'update'])->name('grants.update');
    Route::delete('/grants/{grant}', [App\Http\Controllers\Admin\GrantManagementController::class, 'destroy'])->name('grants.destroy');
    Route::patch('/grants/{grant}/toggle', [App\Http\Controllers\Admin\GrantManagementController::class, 'toggle'])->name('grants.toggle');
    
    // Application Management
    Route::get('/applications', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'index'])->name('applications.index');
    Route::get('/applications/dashboard', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'dashboard'])->name('applications.dashboard');
    Route::get('/applications/{application}', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/edit', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'edit'])->name('applications.edit');
    Route::put('/applications/{application}', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'update'])->name('applications.update');
    Route::post('/applications/{application}/approve', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{application}/reject', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'reject'])->name('applications.reject');
    Route::post('/applications/{application}/start-review', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'startReview'])->name('applications.start-review');
    Route::delete('/applications/{application}', [App\Http\Controllers\Admin\ApplicationManagementController::class, 'destroy'])->name('applications.destroy');
});

// Applicant Routes (require applicant role)
Route::middleware(['auth'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Applicant\ApplicantController::class, 'dashboard'])->name('dashboard');
    
    // Grant Routes
    Route::get('/grants', [App\Http\Controllers\Applicant\GrantController::class, 'index'])->name('grants.index');
    Route::get('/grants/{grant}', [App\Http\Controllers\Applicant\GrantController::class, 'show'])->name('grants.show');
    
    // Application Routes
    Route::get('/applications', [App\Http\Controllers\Applicant\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [App\Http\Controllers\Applicant\ApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/create/{grant}', [App\Http\Controllers\Applicant\ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [App\Http\Controllers\Applicant\ApplicationController::class, 'store'])->name('applications.store');
});