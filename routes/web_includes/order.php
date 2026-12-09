<?php

use App\Http\Controllers\Backend\Order\OrderController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'order'], function () {
    Route::get('/', [OrderController::class, 'index'])->name('backend.order.index');
    Route::post('/filtered', [OrderController::class, 'indexFiltered'])->name('backend.order.filtered');
    Route::get('/create', [OrderController::class, 'create'])->name('backend.order.create');
    Route::post('/store', [OrderController::class, 'store'])->name('backend.order.store');
    Route::get('/get-all-customers', [OrderController::class, 'getAllCustomers'])->name('backend.order.get-all-customers');
    Route::get('/get-all-products', [OrderController::class, 'getAllProducts'])->name('backend.order.get-all-products');
    Route::get('/{id}/invoice', [OrderController::class, 'invoice'])->name('backend.order.invoice');
    Route::get('/{id}/details', [OrderController::class, 'details'])->name('backend.order.details');
    Route::get('/{id}/edit', [OrderController::class, 'edit'])->name('backend.order.edit');
    Route::post('/{id}/update', [OrderController::class, 'update'])->name('backend.order.update');
    Route::get('/{id}/delete', [OrderController::class, 'destroy'])->name('backend.order.delete');
    Route::get('/{id}/get-payment-data', [OrderController::class, 'getPaymentData'])->name('backend.order.payment.get-payment-data');
    Route::get('/{id}/get-due-payment-data', [OrderController::class, 'getDuePaymentData'])->name('backend.order.payment.get-due-payment-data');
    Route::post('/payment/{id}/store', [OrderController::class, 'storePayment'])->name('backend.order.payment.store');
    Route::get('/status', [OrderController::class, 'updateStatus'])->name('backend.order.status');

    Route::post('/send-currier', [OrderController::class, 'sendCurrier'])->name('backend.order.send_currier');
});
