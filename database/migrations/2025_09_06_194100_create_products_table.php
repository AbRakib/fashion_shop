<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('product_category_id')->nullable()->index();
            $table->unsignedInteger('product_sub_category_id')->nullable()->index();
            $table->unsignedInteger('product_brand_id')->nullable()->index();
            $table->unsignedTinyInteger('type')->default(0)->comment('0=single, 1=variable');
            $table->string('name', 255)->index();
            $table->string('slug', 255)->nullable();
            $table->string('sku', 64)->nullable()->index();
            $table->unsignedTinyInteger('unit_type')->default(0)->comment('0=single, 1=multiple');
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->unsignedBigInteger('secondary_unit_id')->nullable();
            $table->unsignedBigInteger('tax_id')->nullable();

            $table->decimal('cost_price', 10,2)->default(0);
            $table->decimal('base_price', 10,2)->default(0);
            $table->unsignedTinyInteger('discount_type')->default(0)->comment('0=percent, 1=amount');
            $table->decimal('discount_value', 12,2)->default(0);
            $table->decimal('discount_amount', 12,2)->default(0);
            $table->decimal('sell_price', 12,2)->default(0);
 
            $table->decimal('min_purchase_price',22,2)->default(0);
            $table->decimal('max_purchase_price',22,2)->default(0);
            $table->decimal('min_sell_price',22,2)->default(0);
            $table->decimal('max_sell_price',22,2)->default(0);
 
 
            // $table->unsignedTinyInteger('reseller_comission_type')->default(0)->comment('0=percent, 1=amount');
            // $table->decimal('reseller_comission_value', 10, 2)->default(0);
            // $table->decimal('reseller_comission_amount', 10, 2)->default(0)->comment('calculated from discounted_price');
 
            // $table->unsignedTinyInteger('telesales_comission_type')->default(0)->comment('0=percent, 1=amount');
            // $table->decimal('telesales_comission_value', 10, 2)->default(0);
            // $table->decimal('telesales_comission_amount', 10, 2)->default(0)->comment('calculated from discounted_price');
 
            $table->unsignedTinyInteger('has_wholesale_price')->default(0)->comment('0=no, 1=yes');
            $table->decimal('wholesale_discount_percent', 10, 2)->default(0);
            $table->decimal('wholesale_min_qty', 10, 2)->default(0);
 
            $table->decimal('purchase_qty', 12,2)->default(0);
            $table->decimal('sell_qty', 12,2)->default(0);
            $table->decimal('purchase_return_qty', 12,2)->default(0);
            $table->decimal('sale_return_qty', 12,2)->default(0);
            $table->decimal('damage_qty', 12,2)->default(0);
            $table->decimal('expired_qty', 12,2)->default(0);
            $table->decimal('available_qty', 12,2)->default(0)->comment('available_qty = purchase_qty - sell_qty - purchase_return_qty - sale_return_qty - damage_qty - expired_qty');
            $table->decimal('alert_qty', 12,2)->default(0);

            $table->tinyInteger('has_serial_no')->default(0)->comment('0=no,1=yes');
            $table->string('rate_code')->nullable();
            $table->tinyInteger('has_warranty')->default(0)->comment('0=no,1=yes');
            $table->integer('warranty_days')->default(0);
            $table->integer('expiry_days')->default(0)->comment('Ex: 90');
            $table->tinyInteger('is_published')->default(0)->comment('0=draft,1=published');
            $table->unsignedBigInteger('is_featured')->default(0)->comment('0=no,1=yes');
            $table->unsignedBigInteger('is_best_sell')->default(0)->comment('0=no,1=yes');
            $table->unsignedBigInteger('is_new_arrival')->default(0)->comment('0=no,1=yes');
            $table->unsignedBigInteger('is_stock_out')->default(0)->comment('0=no,1=yes');
 
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->longText('specification')->nullable();

            $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_robots_tag')->nullable();
            $table->text('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('og_url')->nullable();
            $table->string('og_site_name')->nullable();
            $table->timestamp('article_published_at')->nullable();
            $table->timestamp('article_updated_at')->nullable();
 
            \App\Helpers\MigrationHelper::getCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
