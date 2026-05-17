<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\LanController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// Auth routes (public)
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// LAN API routes (no auth required for heartbeat/discovery)
Route::prefix('lan')->name('lan.')->group(function () {
    Route::get('/heartbeat', [LanController::class, 'heartbeat'])->name('heartbeat');
    Route::get('/discover', [LanController::class, 'discover'])->name('discover');
});

// Protected routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Paramètres du cabinet
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Patients
    Route::resource('patients', PatientController::class);
    Route::patch('patients/{patient}/archive', [PatientController::class, 'archive'])
        ->name('patients.archive');

    // Appointments — json route must come BEFORE resource to avoid conflict
    Route::get('appointments/json', [AppointmentController::class, 'json'])
        ->name('appointments.json');
    Route::resource('appointments', AppointmentController::class);
    Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('appointments.status');

    // Consultations & Documents — médecin/admin only
    Route::middleware('role:medecin')->group(function () {
        Route::get('consultations', [ConsultationController::class, 'index'])->name('consultations.index');
        Route::get('consultations/create', [ConsultationController::class, 'create'])->name('consultations.create');
        Route::post('consultations', [ConsultationController::class, 'store'])->name('consultations.store');
        Route::get('consultations/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
        Route::get('documents/{consultation}/{type}', [DocumentController::class, 'generate'])
            ->name('documents.generate');
    });

    // LAN management routes (authenticated)
    Route::prefix('lan')->name('lan.')->group(function () {
        Route::get('/status', [LanController::class, 'status'])->name('status');
        Route::get('/settings', [LanController::class, 'settings'])->name('settings');
        Route::get('/poll', [LanController::class, 'poll'])->name('poll');
        Route::post('/test-connection', [LanController::class, 'testConnection'])->name('test-connection');
    });
});

