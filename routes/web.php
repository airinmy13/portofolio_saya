<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Panel
Route::middleware(['admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Experiences
    Route::get('/admin/experiences', [AdminController::class, 'experiences'])->name('admin.experiences');
    Route::get('/admin/experiences/create', [AdminController::class, 'experienceCreate'])->name('admin.experiences.create');
    Route::post('/admin/experiences', [AdminController::class, 'experienceStore'])->name('admin.experiences.store');
    Route::get('/admin/experiences/{experience}/edit', [AdminController::class, 'experienceEdit'])->name('admin.experiences.edit');
    Route::put('/admin/experiences/{experience}', [AdminController::class, 'experienceUpdate'])->name('admin.experiences.update');
    Route::delete('/admin/experiences/{experience}', [AdminController::class, 'experienceDestroy'])->name('admin.experiences.destroy');

    // Works
    Route::get('/admin/works', [AdminController::class, 'works'])->name('admin.works');
    Route::get('/admin/works/create', [AdminController::class, 'workCreate'])->name('admin.works.create');
    Route::post('/admin/works', [AdminController::class, 'workStore'])->name('admin.works.store');
    Route::get('/admin/works/{work}/edit', [AdminController::class, 'workEdit'])->name('admin.works.edit');
    Route::put('/admin/works/{work}', [AdminController::class, 'workUpdate'])->name('admin.works.update');
    Route::delete('/admin/works/{work}', [AdminController::class, 'workDestroy'])->name('admin.works.destroy');

    // Certificates
    Route::get('/admin/certificates', [AdminController::class, 'certificates'])->name('admin.certificates');
    Route::get('/admin/certificates/create', [AdminController::class, 'certificateCreate'])->name('admin.certificates.create');
    Route::post('/admin/certificates', [AdminController::class, 'certificateStore'])->name('admin.certificates.store');
    Route::get('/admin/certificates/{certificate}/edit', [AdminController::class, 'certificateEdit'])->name('admin.certificates.edit');
    Route::put('/admin/certificates/{certificate}', [AdminController::class, 'certificateUpdate'])->name('admin.certificates.update');
    Route::delete('/admin/certificates/{certificate}', [AdminController::class, 'certificateDestroy'])->name('admin.certificates.destroy');
});
