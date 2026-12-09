<?php
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\LabTestController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WardController;
use App\Support\Menu;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'search'])->name('search');
    foreach (['operational','financial','department','doctor','pharmacy','laboratory'] as $v) {
        Route::get('/dashboard/'.$v, [DashboardController::class, 'variant'])->defaults('type', $v)->name('dashboard.'.$v);
    }

    // Sidebar submenus that are NOT resource routes (registered FIRST so that
    // e.g. /patients/profile is not swallowed by the resource show route /patients/{patient}).
    // Base URIs and */create are skipped — the resource routes below own those.
    foreach (Menu::all() as $menu) {
        foreach ($menu['children'] as $child) {
            $parts = explode('/', $child['uri']);
            if (count($parts) === 1 || end($parts) === 'create') continue;
            if (in_array($parts[0], ['accounting','reports','dashboard'])) continue; // dedicated controllers below own these
            if (!Route::has($child['route'])) {
                Route::get('/'.$child['uri'], [PageController::class, 'page'])
                    ->defaults('path', $child['uri'])->name($child['route']);
            }
        }
    }

    // Resource routes with Spatie permission middleware (Super Admin holds all permissions).
    Route::middleware('permission:view patients')->group(fn() => Route::resource('patients', PatientController::class));
    Route::middleware('permission:view appointments')->group(fn() => Route::resource('appointments', AppointmentController::class));
    Route::middleware('permission:view doctors')->group(fn() => Route::resource('doctors', DoctorController::class));
    Route::middleware('permission:view departments')->group(fn() => Route::resource('departments', DepartmentController::class));
    Route::middleware('permission:view wards')->group(fn() => Route::resource('wards', WardController::class));
    Route::middleware('permission:view billing')->group(fn() => Route::resource('billing', InvoiceController::class)->parameters(['billing' => 'billing']));
    Route::middleware('permission:view pharmacy')->group(fn() => Route::resource('pharmacy', MedicineController::class));
    Route::middleware('permission:view labs')->group(fn() => Route::resource('labs', LabTestController::class));
    Route::middleware('permission:view inventory')->group(fn() => Route::resource('inventory', InventoryItemController::class));
    Route::middleware('permission:view staff')->group(fn() => Route::resource('staff', EmployeeController::class));

    // Accounting
    Route::prefix('accounting')->name('accounting.')->middleware('permission:view accounting')->group(function () {
        Route::get('/', [AccountingController::class, 'index'])->name('index');
        Route::get('/chart-of-accounts', [AccountingController::class, 'chartOfAccounts'])->name('chart-of-accounts');
        Route::get('/account-categories', [AccountingController::class, 'chartOfAccounts'])->name('account-categories');
        Route::get('/account-heads', [AccountingController::class, 'chartOfAccounts'])->name('account-heads');
        Route::get('/opening-balances', [AccountingController::class, 'report'])->defaults('type','opening-balances')->name('opening-balances');
        foreach (['receipt','payment','journal','contra','purchase','sales'] as $t) {
            Route::get('/'.$t.'-voucher', [AccountingController::class, 'createVoucher'])->defaults('type', $t)->name($t.'-voucher');
        }
        Route::post('/vouchers', [AccountingController::class, 'storeVoucher'])->name('vouchers.store');
        Route::get('/credit-note', [AccountingController::class, 'createVoucher'])->defaults('type','credit-note')->name('credit-note');
        Route::get('/debit-note', [AccountingController::class, 'createVoucher'])->defaults('type','debit-note')->name('debit-note');
        Route::get('/voucher-approval', [AccountingController::class, 'vouchers'])->name('voucher-approval');
        Route::get('/voucher-register', [AccountingController::class, 'vouchers'])->name('voucher-register');
        Route::post('/vouchers/{voucher}/reverse', [AccountingController::class, 'reverseVoucher'])->name('vouchers.reverse');
        Route::get('/general-ledger', [AccountingController::class, 'generalLedger'])->name('general-ledger');
        Route::get('/cash-book', [AccountingController::class, 'generalLedger'])->name('cash-book');
        Route::get('/bank-book', [AccountingController::class, 'generalLedger'])->name('bank-book');
        Route::get('/day-book', [AccountingController::class, 'generalLedger'])->name('day-book');
        Route::get('/trial-balance', [AccountingController::class, 'trialBalance'])->name('trial-balance');
        Route::get('/balance-sheet', [AccountingController::class, 'report'])->defaults('type','balance-sheet')->name('balance-sheet');
        Route::get('/profit-loss', [AccountingController::class, 'report'])->defaults('type','profit-loss')->name('profit-loss');
        Route::get('/cash-flow', [AccountingController::class, 'report'])->defaults('type','cash-flow')->name('cash-flow');
        Route::get('/accounts-receivable', [AccountingController::class, 'report'])->defaults('type','accounts-receivable')->name('accounts-receivable');
        Route::get('/accounts-payable', [AccountingController::class, 'report'])->defaults('type','accounts-payable')->name('accounts-payable');
        Route::get('/patient-ledger', [AccountingController::class, 'report'])->defaults('type','patient-ledger')->name('patient-ledger');
        Route::get('/supplier-ledger', [AccountingController::class, 'report'])->defaults('type','supplier-ledger')->name('supplier-ledger');
        Route::get('/doctor-ledger', [AccountingController::class, 'report'])->defaults('type','doctor-ledger')->name('doctor-ledger');
        Route::get('/employee-ledger', [AccountingController::class, 'report'])->defaults('type','employee-ledger')->name('employee-ledger');
        Route::get('/bank-reconciliation', [AccountingController::class, 'report'])->defaults('type','bank-reconciliation')->name('bank-reconciliation');
    });

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{type}', [ReportController::class, 'show'])->name('reports.show');
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

});
