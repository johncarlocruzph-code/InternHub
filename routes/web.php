<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SecurityLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DtrEntryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('dtr', DtrEntryController::class)
        ->except(['show'])
        ->parameters(['dtr' => 'dtrEntry']);

    Route::resource('documents', DocumentController::class)
        ->only(['index', 'create', 'destroy']);
    Route::post('/documents', [DocumentController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/dtr', [AdminController::class, 'dtr'])->name('dtr');
    Route::get('/documents', [AdminController::class, 'documents'])->name('documents');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/security-log', [SecurityLogController::class, 'index'])->name('security-log');
    Route::patch('/users/{user}/review', [AdminController::class, 'reviewUser'])->name('users.review');
    Route::patch('/dtr/{dtrEntry}/review', [AdminController::class, 'reviewDtr'])->name('dtr.review');
    Route::patch('/documents/{document}/review', [AdminController::class, 'reviewDocument'])->name('documents.review');
});

require __DIR__.'/auth.php';
