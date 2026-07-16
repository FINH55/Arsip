<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ArchiveController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DispositionController;

use App\Http\Controllers\Public\ArchiveController as PublicArchiveController;

use App\Http\Controllers\Auth\LoginController;

Route::get('/', [PublicArchiveController::class, 'index'])->name('home');
Route::get('/arsip/{archive}', [PublicArchiveController::class, 'show'])->name('public.archives.show');

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Portal Routes (User Dashboard)
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\Portal\ProfileController;

Route::middleware(['auth'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/favorit', [PortalController::class, 'favorites'])->name('favorites');
    Route::post('/favorit/{archive}', [PortalController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::get('/riwayat', [PortalController::class, 'history'])->name('history');
    Route::get('/katalog', [PortalController::class, 'browse'])->name('browse');
    Route::get('/download/{archive}', [PortalController::class, 'download'])->name('download');
    
    // Profile Link
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});



Route::prefix('admin')->name('admin.')->middleware(['auth', 'ensure_admin'])->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Note: Middleware 'auth' can be added later
    // Export & Print Routes
    Route::get('archives/export', [ArchiveController::class, 'export'])->name('archives.export');
    Route::get('archives/print', [ArchiveController::class, 'print'])->name('archives.print');
    
    Route::get('logs', [ActivityLogController::class, 'index'])->name('logs.index');
    
    // Disposition Routes
    Route::post('archives/{archive}/dispositions', [DispositionController::class, 'store'])->name('dispositions.store');
    Route::patch('dispositions/{disposition}', [DispositionController::class, 'update'])->name('dispositions.update');
    Route::delete('dispositions/{disposition}', [DispositionController::class, 'destroy'])->name('dispositions.destroy');

    Route::resource('categories', CategoryController::class);
    Route::resource('archives', ArchiveController::class);
    Route::resource('users', UserController::class);
});


