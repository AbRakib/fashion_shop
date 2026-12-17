<?php

use App\Http\Controllers\Backend\Purchase\PurchaseController;
use App\Http\Controllers\Backend\Purchase\PurchasePaymentController;
use App\Http\Controllers\Backend\Purchase\SupplierController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'purchase'], function (){
    Route::get('/', [PurchaseController::class, 'index'])->name('backend.purchase.index');
    Route::post('/filtered', [PurchaseController::class, 'indexFiltered'])->name('backend.purchase.filtered');
    Route::get('/create', [PurchaseController::class, 'create'])->name('backend.purchase.create');
    Route::post('/store', [PurchaseController::class, 'store'])->name('backend.purchase.store');
    Route::get('/{id}/details', [PurchaseController::class, 'details'])->name('backend.purchase.details');
    Route::get('/{id}/pdf', [PurchaseController::class, 'pdf'])->name('backend.purchase.pdf');
    Route::get('/{id}/edit', [PurchaseController::class, 'edit'])->name('backend.purchase.edit');
    Route::post('/{id}/update', [PurchaseController::class, 'update'])->name('backend.purchase.update');
    Route::get('/{id}/delete', [PurchaseController::class, 'delete'])->name('backend.purchase.delete');
    Route::get('/get-all-products', [PurchaseController::class, 'getAllProducts'])->name('backend.purchase.get-all-products');
    Route::get('/get-suppliers', [PurchaseController::class, 'getAllSuppliers'])->name('backend.purchase.get-all-suppliers');
    Route::get('/{id}/get-edit-data', [PurchaseController::class, 'getEditData'])->name('backend.purchase.get-edit-data');
    // payment
    Route::get('/{id}/get-payment-data', [PurchasePaymentController::class, 'getPaymentData'])->name('backend.purchase.payment.get-payment-data');
    Route::post('payment/{id}/store', [PurchasePaymentController::class, 'store'])->name('backend.purchase.payment.store');
    
    Route::group(['prefix' => 'supplier'], function () {
        Route::get('/', [SupplierController::class, 'index'])->name('backend.purchase.supplier.index');
        Route::post('/filtered', [SupplierController::class, 'indexFiltered'])->name('backend.purchase.supplier.filtered');
        Route::get('/create', [SupplierController::class, 'create'])->name('backend.purchase.supplier.create');
        Route::post('/create', [SupplierController::class, 'store'])->name('backend.purchase.supplier.store');
        Route::get('/{id}/edit', [SupplierController::class, 'edit'])->name('backend.purchase.supplier.edit');
        Route::post('/{id}/update', [SupplierController::class, 'update'])->name('backend.purchase.supplier.update');
        Route::get('/{id}/delete', [SupplierController::class, 'delete'])->name('backend.purchase.supplier.delete');
    });
});