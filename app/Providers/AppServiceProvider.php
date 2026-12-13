<?php

namespace App\Providers;

use App\Models\Products\Category;
use App\Models\Products\Product;
use App\Models\Settings\Setting;
use App\Models\Settings\ShippingDelivery;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider {
    /**
     * Register any application services.
     */
    public function register(): void {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {
        Schema::defaultStringLength(191);
        view()->composer('*', function ($view) {
            if ($view->name() === 'admin.order.invoice') {
                return;
            }

           $view->with('global_categories', $this->global_categories(in_array($view->name(), ['home', 'partials.home-header'], true)));
           $view->with('global_company', $this->global_company());
           $view->with('global_shipping_delivery', $this->global_shipping_delivery());
        });
    }

    public function global_categories(bool $withSubcategories = false) {
        $global_categories = Category::where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->when($withSubcategories, fn ($query) => $query->with('subcategories'))
            ->when($withSubcategories, fn ($query) => $query->withCount(['products' => fn ($products) => $products
                ->where('status', Product::STATUS_ACTIVE)
                ->where('is_published', Product::IS_PUBLISHED_YES)]))
            ->get();
        return $global_categories;
    }

    public function global_company() {
        $global_company = Setting::where('deleted', Setting::DELETED_NO)
            ->where('status', Setting::STATUS_ACTIVE)
            ->first();
        return $global_company ?: new Setting();
    }
    public function global_shipping_delivery() {
        $global_shipping_delivery = ShippingDelivery::where('deleted', ShippingDelivery::DELETED_NO)
            ->where('status', ShippingDelivery::STATUS_ACTIVE)
            ->first();
        return $global_shipping_delivery;
    }
}
