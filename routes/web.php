<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CertificateLogController;
use App\Http\Controllers\Admin\CertificateRequestController;
use Illuminate\Support\Facades\Route;

/**
 * Public Routes
 */
Route::get('/', function () {
    return view('welcome');
})->name('home');

/**
 * Public Certificate Requests (No authentication required)
 */
Route::get('/get-certificate', [CertificateController::class, 'publicCreate'])->name('certificates.public.create');
Route::post('/get-certificate', [CertificateController::class, 'publicStore'])->name('certificates.public.store');
Route::get('/certificate-success', [CertificateController::class, 'publicSuccess'])->name('certificates.public.success');

// Alternative routes for authenticated users requesting certificates
Route::get('/certificates/request', [CertificateController::class, 'create'])->name('certificates.create');
Route::post('/certificates/request', [CertificateController::class, 'store'])->name('certificates.store');

/**
 * Authentication Routes
 */
require __DIR__ . '/auth.php';

/**
 * Authenticated User Routes
 */
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Public announcements
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
});

/**
 * Admin Routes
 */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Certificate Requests (Pending approvals)
    Route::get('/certificate-requests', [CertificateRequestController::class, 'index'])
        ->name('certificate-requests.index');
    Route::get('/certificate-requests/{certificateRequest}', [CertificateRequestController::class, 'show'])
        ->name('certificate-requests.show');
    Route::post('/certificate-requests/{certificateRequest}/approve', [CertificateRequestController::class, 'approve'])
        ->name('certificate-requests.approve');
    Route::post('/certificate-requests/{certificateRequest}/reject', [CertificateRequestController::class, 'storeRejection'])
        ->name('certificate-requests.store-rejection');

    // Certificate Logs
    Route::get('/certificate-logs', [CertificateLogController::class, 'index'])
        ->name('certificate-logs.index');
    Route::get('/certificate-logs/{certificateLog}/download', [CertificateLogController::class, 'download'])
        ->name('certificate-logs.download');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

    // Announcements
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
});
