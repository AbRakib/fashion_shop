<?php

use App\Http\Controllers\Backend\Accounting\ChartOfAccountController;
use App\Http\Controllers\Backend\Accounting\CashInController;
use App\Http\Controllers\Backend\Accounting\CashOutController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'accounting'], function () {
    Route::group(['prefix' => 'accounts'], function () {
        Route::get('/', [ChartOfAccountController::class, 'index'])->name('backend.accounting.chart_of_accounts.index');
        Route::post('/store', [ChartOfAccountController::class, 'store'])->name('backend.accounting.chart_of_accounts.store');
    });

    Route::group(['prefix' => 'cash-in'], function () {
        Route::get('/', [CashInController::class, 'index'])->name('backend.accounting.cash_in.index');
        Route::post('/filtered', [CashInController::class, 'indexFiltered'])->name('backend.accounting.cash_in.filtered');
        Route::post('/store', [CashInController::class, 'store'])->name('backend.accounting.cash_in.store');
    });

    Route::group(['prefix' => 'cash-out'], function () {
        Route::get('/', [CashOutController::class, 'index'])->name('backend.accounting.cash_out.index');
        Route::post('/filtered', [CashOutController::class, 'indexFiltered'])->name('backend.accounting.cash_out.filtered');
        Route::post('/store', [CashOutController::class, 'store'])->name('backend.accounting.cash_out.store');
    });
});
