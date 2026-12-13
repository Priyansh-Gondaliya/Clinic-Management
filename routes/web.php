<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\VisitController;
use App\Http\Middleware\EnsureClinicAuthenticated;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Login is the only public page. Everything else requires a signed-in session.
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::middleware(EnsureClinicAuthenticated::class)->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Payment detail route must be declared before the payments resource,
    // otherwise "/payments/pending" is captured by "payments/{payment}".
    Route::get('/payments/pending', [PaymentController::class, 'pendingPayments'])
        ->name('payments.pending');

    // Reports index (Route::view keeps `route:cache` working; closures cannot be cached)
    Route::view('/reports', 'reports.index')->name('reports.index');

    // Resource Routes
    Route::resource('patients', PatientController::class);
    Route::resource('visits', VisitController::class);
    Route::resource('medicines', MedicineController::class);
    Route::resource('treatments', TreatmentController::class);
    Route::resource('payments', PaymentController::class);

    // Medicine Routes
    Route::post('/medicines/{medicine}/stock', [MedicineController::class, 'updateStock'])
        ->name('medicines.stock.update');

    // Report Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/pending', [ReportController::class, 'pending'])->name('pending');
        Route::get('/overview', [ReportController::class, 'overview'])->name('overview');
        Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
    });

    // Keyboard Shortcuts Route
    Route::view('/shortcuts', 'shortcuts')->name('shortcuts');
});
