<?php

use App\Http\Controllers\Setting\BannerController;
use App\Http\Controllers\Setting\PageController;
use App\Http\Controllers\Setting\CustomerReviewController;
use App\Http\Controllers\Setting\CurrierController;
use App\Http\Controllers\Setting\DeliveryChargeController;
use App\Http\Controllers\Setting\PaymentMethodController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\Setting\ShippingDeliveryController;
use App\Http\Controllers\Setting\SliderController;
use App\Http\Controllers\Setting\TaxController;
use Illuminate\Support\Facades\Route;

Route::prefix('/admin')->middleware('auth')->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('backend.setting.index');
    Route::post('/filtered', [SettingController::class, 'indexFiltered'])->name('backend.setting.filtered');
    Route::post('/setting-update', [SettingController::class, 'update'])->name('backend.setting.update');
    //Route settings
    Route::prefix('taxes')->group(function () {
        Route::get('/', [TaxController::class, 'index'])->name('backend.taxes.index');
        Route::post('/filtered', [TaxController::class, 'indexFiltered'])->name('backend.tax.filtered');
        Route::post('/store', [TaxController::class, 'store'])->name('backend.tax.store');
        Route::get('/{id}/edit', [TaxController::class, 'edit'])->name('backend.tax.edit');
        Route::post('/{id}/update', [TaxController::class, 'update'])->name('backend.tax.update');
        Route::get('/{id}/delete', [TaxController::class, 'delete'])->name('backend.tax.delete');
    });

     //Route shipping & delivery settings
    Route::prefix('shipping-delivery')->group(function () {
        Route::get('/', [ShippingDeliveryController::class, 'index'])->name('backend.shipping.delivery.index');
        Route::post('/filtered', [ShippingDeliveryController::class, 'indexFiltered'])->name('backend.shipping.delivery.filtered');
        Route::post('/update', [ShippingDeliveryController::class, 'update'])->name('backend.shipping.delivery.update');
    });
    
     //Route shipping & delivery settings
    Route::prefix('slider')->group(function () {
        Route::get('/', [SliderController::class, 'index'])->name('backend.slider.index');
        Route::post('/filtered', [SliderController::class, 'indexFiltered'])->name('backend.slider.filtered');
        Route::post('/store', [SliderController::class, 'store'])->name('backend.slider.store');
        Route::get('/{id}/edit', [SliderController::class, 'edit'])->name('backend.slider.edit');
        Route::post('/{id}/update', [SliderController::class, 'update'])->name('backend.slider.update');
        Route::get('/{id}/toggle-status', [SliderController::class, 'toggleStatus'])->name('backend.slider.toggle.status');
        Route::get('/{id}/delete', [SliderController::class, 'delete'])->name('backend.slider.delete');
    });
    
    Route::prefix('banners')->group(function () {
        Route::get('/', [BannerController::class, 'index'])->name('backend.banner.index');
        Route::post('/filtered', [BannerController::class, 'filtered'])->name('backend.banner.filtered');
        Route::post('/store', [BannerController::class, 'store'])->name('backend.banner.store');
        Route::get('/{id}/edit', [BannerController::class, 'edit'])->name('backend.banner.edit');
        Route::post('/{id}/update', [BannerController::class, 'update'])->name('backend.banner.update');
        Route::get('/{id}/toggle-status', [BannerController::class, 'toggleStatus'])->name('backend.banner.toggle.status');
        Route::get('/{id}/delete', [BannerController::class, 'delete'])->name('backend.banner.delete');
    });

    Route::get('/pages', [PageController::class, 'index'])->name('backend.page.index');
    Route::post('/pages/{id}', [PageController::class, 'update'])->name('backend.page.update');
    Route::get('/customer-reviews', [CustomerReviewController::class, 'index'])->name('backend.customer-review.index');
    Route::post('/customer-reviews', [CustomerReviewController::class, 'store'])->name('backend.customer-review.store');
    Route::put('/customer-reviews/{id}', [CustomerReviewController::class, 'update'])->name('backend.customer-review.update');
    Route::delete('/customer-reviews/{id}', [CustomerReviewController::class, 'destroy'])->name('backend.customer-review.destroy');

    //Route payment method settings
    Route::prefix('payment-method')->group(function () {
        Route::get('/', [PaymentMethodController::class, 'index'])->name('backend.payment.method.index');
        Route::post('/filtered', [PaymentMethodController::class, 'indexFiltered'])->name('backend.payment.method.filtered');
        Route::post('/store', [PaymentMethodController::class, 'store'])->name('backend.payment.method.store');
        Route::get('/{id}/edit', [PaymentMethodController::class, 'edit'])->name('backend.payment.method.edit');
        Route::post('/{id}/update', [PaymentMethodController::class, 'update'])->name('backend.payment.method.update');
        Route::get('/{id}/delete', [PaymentMethodController::class, 'delete'])->name('backend.payment.method.delete');
    });

    //Route delivery charge settings
    Route::prefix('delivery-charge')->group(function () {
        Route::get('/', [DeliveryChargeController::class, 'index'])->name('backend.delivery.charge.index');
        Route::post('/filtered', [DeliveryChargeController::class, 'indexFiltered'])->name('backend.delivery.charge.filtered');
        Route::post('/store', [DeliveryChargeController::class, 'store'])->name('backend.delivery.charge.store');
        Route::get('/{id}/edit', [DeliveryChargeController::class, 'edit'])->name('backend.delivery.charge.edit');
        Route::post('/{id}/update', [DeliveryChargeController::class, 'update'])->name('backend.delivery.charge.update');
        Route::get('/{id}/delete', [DeliveryChargeController::class, 'delete'])->name('backend.delivery.charge.delete');
    });
    
    //Route currier setup
    Route::prefix('currier-setup')->group(function () {
        Route::get('/', [CurrierController::class, 'index'])->name('backend.currier.index');
        Route::post('/filtered', [CurrierController::class, 'indexFiltered'])->name('backend.currier.filtered');
        Route::post('/update', [CurrierController::class, 'update'])->name('backend.currier.update');
    });

});
