<?php

//unit route

use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\Product\ProductController;
use App\Http\Controllers\Backend\Product\UnitController;
use App\Http\Controllers\Backend\Product\VariationController;
use App\Http\Controllers\Backend\SubCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('/admin')->middleware('auth')->group(function () {
    //Route products
    Route::prefix('product')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('backend.product.index');
        Route::post('/filtered', [ProductController::class, 'indexFiltered'])->name('backend.product.filtered');
        Route::get('/create', [ProductController::class, 'create'])->name('backend.product.create');
        Route::post('/store', [ProductController::class, 'store'])->name('backend.product.store');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('backend.product.edit');
        Route::post('/{id}/update', [ProductController::class, 'update'])->name('backend.product.update');
        Route::get('/{id}/publish', [ProductController::class, 'publish'])->name('backend.product.publish');
        Route::get('/{id}/delete', [ProductController::class, 'delete'])->name('backend.product.delete');

        Route::get('/template-value', [ProductController::class, 'getTemplateValue'])->name('backend.product.variation.template.value');

        Route::get('/{id}/subcategories-by-category', [ProductController::class, 'getSubCategoriesByCategory'])->name('backend.get.subcategories.by.category');
    });

    //category route
    Route::prefix('category')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('backend.categories.index');
        Route::post('/filtered', [CategoryController::class, 'indexFiltered'])->name('backend.category.filtered');
        Route::post('/store', [CategoryController::class, 'store'])->name('backend.category.store');
        Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('backend.category.edit');
        Route::post('/{id}/update', [CategoryController::class, 'update'])->name('backend.category.update');
        Route::get('/{id}/delete', [CategoryController::class, 'delete'])->name('backend.category.delete');
    });

    //subcategory route
    Route::prefix('subcategory')->group(function () {
        Route::get('/', [SubCategoryController::class, 'index'])->name('backend.subcategories.index');
        Route::post('/filtered', [SubCategoryController::class, 'indexFiltered'])->name('backend.subcategory.filtered');
        Route::post('/store', [SubCategoryController::class, 'store'])->name('backend.subcategory.store');
        Route::get('/{id}/edit', [SubCategoryController::class, 'edit'])->name('backend.subcategory.edit');
        Route::post('/{id}/update', [SubCategoryController::class, 'update'])->name('backend.subcategory.update');
        Route::get('/{id}/delete', [SubCategoryController::class, 'destroy'])->name('backend.subcategory.delete');
    });

    //brands route
    Route::prefix('brand')->group(function () {
        Route::get('/', [BrandController::class, 'index'])->name('backend.brands.index');
        Route::post('/filtered', [BrandController::class, 'indexFiltered'])->name('backend.brand.filtered');
        Route::post('/store', [BrandController::class, 'store'])->name('backend.brand.store');
        Route::get('/{id}/edit', [BrandController::class, 'edit'])->name('backend.brand.edit');
        Route::post('/{id}/update', [BrandController::class, 'update'])->name('backend.brand.update');
        Route::get('/{id}/delete', [BrandController::class, 'destroy'])->name('backend.brand.delete');
    });

    //Route units
    Route::prefix('unit')->group(function () {
        Route::get('/', [UnitController::class, 'index'])->name('backend.units.index');
        Route::post('/filtered', [UnitController::class, 'indexFiltered'])->name('backend.unit.filtered');
        Route::post('/store', [UnitController::class, 'store'])->name('backend.unit.store');
        Route::get('/{id}/edit', [UnitController::class, 'edit'])->name('backend.unit.edit');
        Route::post('/{id}/update', [UnitController::class, 'update'])->name('backend.unit.update');
        Route::get('/{id}/delete', [UnitController::class, 'delete'])->name('backend.unit.delete');
    });

    //Route units
    Route::prefix('variation')->group(function () {
        Route::get('/', [VariationController::class, 'index'])->name('backend.variations.index');
        Route::post('/filtered', [VariationController::class, 'indexFiltered'])->name('backend.variation.filtered');
        Route::post('/store', [VariationController::class, 'store'])->name('backend.variation.store');
        Route::get('/{id}/edit', [VariationController::class, 'edit'])->name('backend.variation.edit');
        Route::post('/{id}/update', [VariationController::class, 'update'])->name('backend.variation.update');
        Route::get('/{id}/delete', [VariationController::class, 'delete'])->name('backend.variation.delete');
    });
});
