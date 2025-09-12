<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdviceController;
use App\Http\Controllers\SchwabController;
use App\Services\SchwabService;
use App\Models\AdviceLog;
use App\Http\Controllers\ReportsController;

Route::get('/', function () {
    return view('welcome');
});

// 🔒 Auth-protected routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Reports
    Route::get('/reports', function () {
        return view('reports');
    })->name('reports');

    // Advice
    Route::get('/advice', [AdviceController::class, 'suggest'])->name('advice.suggest');
    Route::get('/advice/logs', function () {
        return view('advice.logs', [
            'logs' => AdviceLog::latest()->paginate(20),
        ]);
    })->name('advice.logs');

    // Schwab routes
    Route::get('/schwab/connect', [SchwabController::class, 'connect'])->name('schwab.connect');
    Route::get('/schwab/callback', [SchwabController::class, 'callback'])->name('schwab.callback');
    Route::get('/schwab/test-sandbox', [SchwabController::class, 'testSandbox']);

    // Schwab test endpoint
    Route::get('/advice/test', function (SchwabService $schwab) {
        return response()->json([
            'account'   => $schwab->accountOverview(),
            'positions' => $schwab->positions(),
            'cash'      => $schwab->cash(),
            'orders'    => $schwab->orders(),
            'quotes'    => $schwab->quotes(['AAPL', 'VOO']),
        ]);
    });
});

// Reports
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports');
});

// Profile management
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
