<?php

use App\Http\Controllers\BillPdfController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PeriodBillsPdfController;
use App\Http\Controllers\ReceiptPdfController;
use App\Livewire\BillingPage;
use App\Livewire\TariffForm;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Home: each role lands on its own screen. Other roles get theirs when their teammates build them.
    Route::get('/', function () {
        abort_unless(auth()->user()->hasAnyRole(['owner', 'office_staff']), 403, 'No screen is available for your role yet.');

        return redirect()->route('billing.index');
    });

    // BR-01: only the owner and office staff set prices and generate bills
    Route::middleware('role:owner|office_staff')->group(function () {
        Route::get('/tariff', TariffForm::class)->name('tariff');
        Route::get('/billing', BillingPage::class)->name('billing.index');
    });

    // OP-10 and receipts: owner, office staff, collector
    Route::middleware('role:owner|office_staff|collector')->group(function () {
        Route::get('/bills/{bill}/pdf', BillPdfController::class)->name('bills.pdf');
        Route::get('/billing-periods/{period}/bills.pdf', PeriodBillsPdfController::class)->name('bills.period-pdf');
        Route::get('/payments/{payment}/receipt', ReceiptPdfController::class)->name('receipts.pdf');
    });
});
