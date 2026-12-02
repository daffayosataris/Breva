<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\BranchMenuController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\DashboardController; // TAMBAHAN DASHBOARD
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::post('/reservations', [LandingController::class, 'storeReservation'])->name('landing.reservations.store');
Route::post('/feedbacks', [LandingController::class, 'storeFeedback'])->name('landing.feedbacks.store');

// UBAH ROUTE DASHBOARD KE CONTROLLER BARU
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('branches', BranchController::class)->except(['create', 'show', 'edit']);
    Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
    Route::resource('menus', MenuController::class)->except(['create', 'show', 'edit']);
    Route::get('/branch-menus', [BranchMenuController::class, 'index'])->name('branch-menus.index');
    Route::post('/branch-menus/toggle', [BranchMenuController::class, 'toggle'])->name('branch-menus.toggle');
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::resource('expenses', ExpenseController::class)->only(['index', 'store', 'destroy']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::resource('reservations-admin', ReservationController::class)->only(['index', 'update', 'destroy']);
    Route::resource('feedbacks-admin', FeedbackController::class)->only(['index', 'destroy']);
    Route::get('/audits', [AuditController::class, 'index'])->name('audits.index');
});

require __DIR__.'/auth.php';