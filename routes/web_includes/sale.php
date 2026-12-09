<?php

use App\Http\Controllers\Backend\Customer\CustomerController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'customer'], function () {
    Route::get('/', [CustomerController::class, 'index'])->name('backend.customer.index');
    Route::post('/filtered', [CustomerController::class, 'indexFiltered'])->name('backend.customer.filtered');
    Route::post('/store', [CustomerController::class, 'store'])->name('backend.customer.store');
    Route::get('/{id}/edit', [CustomerController::class, 'edit'])->name('backend.customer.edit');
    Route::post('/{id}/update', [CustomerController::class, 'update'])->name('backend.customer.update');
    Route::get('/{id}/delete', [CustomerController::class, 'destroy'])->name('backend.customer.delete');
});