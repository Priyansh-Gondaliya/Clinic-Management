<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Resource Routes
Route::resource('patients', PatientController::class);
Route::resource('visits', VisitController::class);
Route::resource('medicines', MedicineController::class);
Route::resource('treatments', TreatmentController::class);
Route::resource('payments', PaymentController::class);

// Medicine Routes
Route::post('/medicines/{medicine}/stock', [MedicineController::class, 'updateStock'])
    ->name('medicines.stock.update');

// Payment Routes
Route::get('/payments/pending', [PaymentController::class, 'pendingPayments'])
    ->name('payments.pending');

// Report Routes
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/pending', [ReportController::class, 'pending'])->name('pending');
    Route::get('/overview', [ReportController::class, 'overview'])->name('overview');
    Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
});

// Keyboard Shortcuts Route
Route::get('/shortcuts', function () {
    return view('shortcuts');
})->name('shortcuts');
