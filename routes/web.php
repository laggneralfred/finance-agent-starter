<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdviceController;
use App\Http\Controllers\SchwabController;
use App\Services\SchwabService;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/reports', function () {
        return view('reports');
    })->name('reports');
});

// Schwab routes
Route::get('/schwab/connect', [SchwabController::class, 'connect'])->name('schwab.connect');
Route::get('/schwab/callback', [SchwabController::class, 'callback'])->name('schwab.callback');
Route::get('/schwab/test-sandbox', [SchwabController::class, 'testSandbox'])->middleware('auth');

// Schwab test endpoint
Route::get('/advice/test', function (SchwabService $schwab) {
    return response()->json([
        'account'   => $schwab->accountOverview(),
        'positions' => $schwab->positions(),
        'cash'      => $schwab->cash(),
        'orders'    => $schwab->orders(),
        'quotes'    => $schwab->quotes(['AAPL','VOO']),
    ]);
});

// Advice
Route::get('/advice', [AdviceController::class, 'suggest'])->name('advice.suggest');
use App\Models\AdviceLog;

Route::get('/advice/logs', function () {
    return view('advice.logs', [
        'logs' => AdviceLog::latest()->paginate(20),
    ]);
})->name('advice.logs');

require __DIR__.'/auth.php';
